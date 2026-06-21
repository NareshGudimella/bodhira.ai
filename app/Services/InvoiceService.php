<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class InvoiceService
{
    /** GST rate in basis points (1800 = 18.00 %). Set to 0 to disable. */
    public const TAX_RATE_BPS = 1800;

    /** Create a pending Invoice row from a paid Subscription. */
    public function issue(Subscription $subscription, Plan $plan, string $cycle, User $buyer): Invoice
    {
        $base = $plan->pricePaiseFor($cycle);                 // pre-tax, in paise
        $tax  = (int) round($base * self::TAX_RATE_BPS / 10000);
        $total = $base + $tax;

        return Invoice::create([
            'number'           => Invoice::nextNumber(),
            'user_id'          => $buyer->id,
            'school_id'        => $buyer->school_id,
            'subscription_id'  => $subscription->id,
            'plan_key'         => $plan->key,
            'plan_name'        => $plan->name,
            'cycle'            => $cycle,
            'amount_paise'     => $base,
            'tax_rate_bps'     => self::TAX_RATE_BPS,
            'tax_paise'        => $tax,
            'total_paise'      => $total,
            'currency'         => 'INR',
            'status'           => 'pending',
            'issued_at'        => now(),
            'billing_name'     => $buyer->name,
            'billing_email'    => $buyer->email,
        ]);
    }

    /** Mark an invoice paid, link the payment, and generate the PDF + email. */
    public function markPaid(Invoice $invoice, ?int $paymentId = null): Invoice
    {
        $invoice->fill([
            'status' => 'paid',
            'paid_at' => now(),
            'payment_id' => $paymentId,
        ])->save();

        $this->generatePdf($invoice);
        $this->emailInvoice($invoice);

        return $invoice->fresh();
    }

    /** Render the invoice as a PDF and persist its path on the row. */
    public function generatePdf(Invoice $invoice): string
    {
        $invoice->loadMissing(['user', 'school']);

        $html = view('billing.invoice-pdf', compact('invoice'))->render();

        $relPath = "invoices/{$invoice->id}/{$invoice->number}.pdf";
        $absPath = Storage::disk('public')->path($relPath);
        @mkdir(dirname($absPath), 0775, true);

        try {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html)->setPaper('a4');
            $pdf->save($absPath);
        } catch (\Throwable) {
            // Dompdf not installed yet — write the HTML so we still have something on file.
            file_put_contents(str_replace('.pdf', '.html', $absPath), $html);
            $relPath = str_replace('.pdf', '.html', $relPath);
        }

        $invoice->forceFill(['pdf_path' => $relPath])->save();
        return $absPath;
    }

    /** Email the invoice PDF as an attachment to the billing_email. */
    public function emailInvoice(Invoice $invoice): void
    {
        if (! $invoice->billing_email) return;

        try {
            Mail::raw($this->plainTextBody($invoice), function ($m) use ($invoice) {
                $m->to($invoice->billing_email, $invoice->billing_name ?: null)
                  ->subject('Your Bodhira invoice · '.$invoice->number);

                if ($invoice->pdf_path) {
                    $abs = Storage::disk('public')->path($invoice->pdf_path);
                    if (is_file($abs)) {
                        $m->attach($abs, ['as' => $invoice->number.'.pdf', 'mime' => 'application/pdf']);
                    }
                }
            });
            $invoice->forceFill(['email_sent_at' => now()])->save();
        } catch (\Throwable $e) {
            \Log::warning('InvoiceService.emailInvoice failed', [
                'invoice' => $invoice->number,
                'err' => $e->getMessage(),
            ]);
        }
    }

    protected function plainTextBody(Invoice $invoice): string
    {
        $total = number_format($invoice->total, 2);
        return <<<TXT
        Hi {$invoice->billing_name},

        Thanks for your payment! Your invoice {$invoice->number} for ₹{$total} is attached.

        Plan: {$invoice->plan_name} ({$invoice->cycle})
        Issued: {$invoice->issued_at->format('M j, Y')}

        You can also view it any time in your Bodhira account.

        — The Bodhira team
        TXT;
    }
}

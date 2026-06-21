<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Services\FileUploadService;
use App\Support\Audit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Schema-driven CRUD for the simple CMS content collections (services, features,
 * FAQs, testimonials, team, categories, social links). Subclasses declare the
 * model, labels and a field schema; two generic Blade views render everything.
 *
 * A field schema entry:
 *   ['name'=>'title','label'=>'Title','type'=>'text','rules'=>['required','string','max:160'],
 *    'col'=>true,            // show as a column on the index table
 *    'help'=>'…','options'=>[...], 'span'=>2]
 *
 * Supported types: text, textarea, richtext, number, boolean, select, image, color, tags(json lines).
 */
abstract class CmsResourceController extends Controller
{
    /** @return class-string<Model> */
    abstract protected function model(): string;

    /** Route base, e.g. 'cms.services' (expects .index/.create/.store/.edit/.update/.destroy). */
    abstract protected function routeBase(): string;

    /** Singular + plural labels: ['Service','Services']. */
    abstract protected function labels(): array;

    /** Field schema (see class docblock). */
    abstract protected function fields(): array;

    /** Eloquent query ordering for the index. */
    protected function indexQuery()
    {
        $m = $this->model();
        return $m::query()->orderBy('sort_order')->orderByDesc('id');
    }

    public function index()
    {
        return view('cms.resource.index', [
            'rows'      => $this->indexQuery()->get(),
            'fields'    => $this->fields(),
            'labels'    => $this->labels(),
            'routeBase' => $this->routeBase(),
            'toggleable'=> $this->isToggleable(),
        ]);
    }

    public function create()
    {
        return $this->form(null);
    }

    public function edit($id)
    {
        $m = $this->model();
        return $this->form($m::findOrFail($id));
    }

    public function store(Request $request, FileUploadService $uploads)
    {
        $m = $this->model();
        $row = new $m;
        $this->fill($row, $request, $uploads);
        $row->save();
        Audit::log($this->routeBase().'.created', $row);

        return redirect()->route($this->routeBase().'.index')
            ->with('status', $this->labels()[0].' created.');
    }

    public function update(Request $request, FileUploadService $uploads, $id)
    {
        $m = $this->model();
        $row = $m::findOrFail($id);
        $this->fill($row, $request, $uploads);
        $row->save();
        Audit::log($this->routeBase().'.updated', $row);

        return redirect()->route($this->routeBase().'.index')
            ->with('status', $this->labels()[0].' updated.');
    }

    public function destroy($id)
    {
        $m = $this->model();
        $row = $m::findOrFail($id);
        $row->delete();
        Audit::log($this->routeBase().'.deleted', $row);

        return back()->with('status', $this->labels()[0].' deleted.');
    }

    public function toggle($id)
    {
        $m = $this->model();
        $row = $m::findOrFail($id);
        $row->is_active = ! $row->is_active;
        $row->save();

        return back()->with('status', $row->is_active ? $this->labels()[0].' is now visible.' : $this->labels()[0].' hidden.');
    }

    protected function isToggleable(): bool
    {
        return collect($this->fields())->contains(fn ($f) => ($f['name'] ?? null) === 'is_active');
    }

    protected function form(?Model $row)
    {
        return view('cms.resource.form', [
            'row'       => $row,
            'fields'    => $this->fields(),
            'labels'    => $this->labels(),
            'routeBase' => $this->routeBase(),
        ]);
    }

    protected function fill(Model $row, Request $request, FileUploadService $uploads): void
    {
        $rules = [];
        foreach ($this->fields() as $f) {
            $rules[$f['name']] = $f['rules'] ?? ['nullable'];
            if (($f['type'] ?? '') === 'image') {
                $rules[$f['name'].'_file'] = ['nullable', 'image', 'max:10240'];
            }
        }
        $data = $request->validate($rules);

        foreach ($this->fields() as $f) {
            $name = $f['name'];
            $type = $f['type'] ?? 'text';

            $value = match ($type) {
                'boolean' => $request->boolean($name),
                'number'  => $request->filled($name) ? (int) $request->input($name) : 0,
                'tags'    => collect(explode("\n", (string) $request->input($name)))
                                ->map(fn ($v) => trim($v))->filter()->values()->all(),
                'image'   => $this->resolveImage($request, $uploads, $f, $row),
                default   => $request->input($name),
            };

            // Auto-slug when a slug field is empty (from title or name).
            if ($name === 'slug' && empty($value)) {
                $source = $request->input('title') ?: $request->input('name');
                if ($source) {
                    $value = Str::slug($source);
                }
            }

            $row->{$name} = $value;
        }
    }

    protected function resolveImage(Request $request, FileUploadService $uploads, array $field, Model $row)
    {
        $name = $field['name'];
        if ($request->hasFile($name.'_file')) {
            $uploads->deleteCloud($row->{$name} ?? null);
            return $uploads->storeCloud($request->file($name.'_file'), 'image');
        }
        // Keep typed URL or existing value.
        return $request->filled($name) ? $request->input($name) : ($row->{$name} ?? null);
    }
}

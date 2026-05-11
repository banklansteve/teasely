<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\AdminRegistry;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class ResourceController extends Controller
{
    public function index(Request $request, string $slug): Response
    {
        $resolved = AdminRegistry::resolve($slug);
        $definition = $resolved['definition'];
        /** @var class-string<Model> $class */
        $class = $resolved['model'];

        $columns = $definition['list_columns'] ?? ['id'];

        $query = $class::query();

        $searchColumns = $definition['search_columns'] ?? [];

        $search = $request->string('search')->trim();
        if ($search !== '' && $searchColumns !== []) {
            $query->where(function ($q) use ($searchColumns, $search): void {
                foreach ($searchColumns as $column) {
                    $q->orWhere($column, 'like', '%'.$search.'%');
                }
            });
        }

        $rows = $query
            ->paginate(20)
            ->through(function (Model $record) use ($columns) {
                $row = ['id' => $record->getKey()];
                foreach ($columns as $column) {
                    $row[$column] = data_get($record, $column);
                }

                return $row;
            })
            ->withQueryString();

        return Inertia::render('Admin/Resource/Index', [
            'slug' => $slug,
            'title' => $definition['title'],
            'columns' => $columns,
            'rows' => $rows,
            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    public function show(Request $request, string $slug, mixed $id): Response
    {
        $resolved = AdminRegistry::resolve($slug);
        $definition = $resolved['definition'];
        /** @var class-string<Model> $class */
        $class = $resolved['model'];

        $record = $class::query()->findOrFail($id);

        return Inertia::render('Admin/Resource/Show', [
            'slug' => $slug,
            'title' => $definition['title'],
            'record' => $record->withoutRelations()->toArray(),
        ]);
    }

    public function edit(Request $request, string $slug, mixed $id): Response
    {
        $resolved = AdminRegistry::resolve($slug);
        $definition = $resolved['definition'];
        /** @var class-string<Model> $class */
        $class = $resolved['model'];

        $record = $class::query()->findOrFail($id);
        $editable = $definition['editable'] ?? [];

        $prefill = collect($editable)
            ->mapWithKeys(static fn ($field) => [$field => data_get($record, $field)])
            ->all();

        return Inertia::render('Admin/Resource/Edit', [
            'slug' => $slug,
            'title' => $definition['title'],
            'editable' => $editable,
            'recordId' => $record->getKey(),
            'form' => $prefill,
        ]);
    }

    public function update(Request $request, string $slug, mixed $id): RedirectResponse
    {
        $resolved = AdminRegistry::resolve($slug);
        $definition = $resolved['definition'];
        /** @var class-string<Model> $class */
        $class = $resolved['model'];

        /** @var Model $record */
        $record = $class::query()->findOrFail($id);

        $editable = collect($definition['editable'] ?? [])
            ->values()
            ->all();

        if ($editable === []) {
            throw ValidationException::withMessages([
                '*' => ['No editable fields configured for this resource.'],
            ]);
        }

        $rules = [];

        foreach ($editable as $field) {
            if (str_ends_with($field, '_id')) {
                $rules[$field] = ['sometimes', 'nullable'];
            } elseif ($field === 'email') {
                $rules[$field] = ['sometimes', 'nullable', 'email'];
            } elseif ($field === 'is_active') {
                $rules[$field] = ['sometimes', 'boolean'];
            } elseif ($field === 'body' || $field === 'bio') {
                $rules[$field] = ['sometimes', 'nullable', 'string'];
            } else {
                $rules[$field] = ['sometimes', 'nullable', 'string'];
            }
        }

        $data = $request->validate($rules);

        foreach ($editable as $field) {
            if (! array_key_exists($field, $data)) {
                continue;
            }

            if ($field === 'is_active') {
                $record->is_active = filter_var($data[$field], FILTER_VALIDATE_BOOLEAN);

                continue;
            }

            $record->$field = $data[$field];
        }

        $record->save();

        return redirect()
            ->route('admin.resources.show', [$slug, $record->getKey()])
            ->with('status', 'Record updated.');
    }

    public function destroy(Request $request, string $slug, mixed $id): RedirectResponse
    {
        $resolved = AdminRegistry::resolve($slug);
        /** @var class-string<Model> $class */
        $class = $resolved['model'];

        $record = $class::query()->findOrFail($id);
        $record->delete();

        return redirect()->route('admin.resources.index', $slug)->with('status', 'Record deleted.');
    }
}

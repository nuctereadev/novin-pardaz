<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ResourceController extends Controller
{
    public function index(Request $request, string $resource)
    {
        $config = $this->config($resource);
        $model = $config['model'];
        $search = trim((string) $request->query('q'));

        $items = $model::query()
            ->when($search !== '', fn ($query) => $query->where($config['title_field'], 'like', '%'.$search.'%'))
            ->orderBy($config['order'] ?? 'id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.resources.index', compact('config', 'resource', 'items', 'search'));
    }

    public function create(string $resource)
    {
        $config = $this->config($resource);

        return view('admin.resources.form', ['config' => $config, 'resource' => $resource, 'item' => null]);
    }

    public function store(Request $request, string $resource)
    {
        $config = $this->config($resource);
        $model = $config['model'];

        $model::create($this->payload($request, $config));

        return redirect()->route('admin.resources.index', $resource)
            ->with('status', $config['singular'].' اضافه شد.');
    }

    public function edit(string $resource, int $id)
    {
        $config = $this->config($resource);
        $model = $config['model'];

        return view('admin.resources.form', ['config' => $config, 'resource' => $resource, 'item' => $model::findOrFail($id)]);
    }

    public function update(Request $request, string $resource, int $id)
    {
        $config = $this->config($resource);
        $model = $config['model'];

        $model::findOrFail($id)->update($this->payload($request, $config));

        return redirect()->route('admin.resources.index', $resource)
            ->with('status', $config['singular'].' ذخیره شد.');
    }

    public function destroy(string $resource, int $id)
    {
        $config = $this->config($resource);
        $model = $config['model'];

        $model::findOrFail($id)->delete();

        return redirect()->route('admin.resources.index', $resource)
            ->with('status', $config['singular'].' حذف شد.');
    }

    private function config(string $resource): array
    {
        $config = config('admin.resources.'.$resource);
        abort_if($config === null, 404);

        return $config;
    }

    private function payload(Request $request, array $config): array
    {
        $request->validate($this->rules($config));

        $data = [];
        foreach ($config['fields'] as $key => $field) {
            $type = $field['type'];

            if ($type === 'select' && trim((string) $request->input($key)) === '') {
                continue;
            }

            $data[$key] = match ($type) {
                'bool' => $request->boolean($key),
                'number' => (int) $request->input($key, 0),
                'lines' => array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $request->input($key))), fn ($line) => $line !== '')),
                default => $request->input($key),
            };
        }

        return $data;
    }

    private function rules(array $config): array
    {
        $rules = [];
        foreach ($config['fields'] as $key => $field) {
            $rules[$key] = match ($field['type']) {
                'bool' => ['boolean'],
                'number' => ['nullable', 'integer'],
                'lines' => ['nullable', 'string'],
                'select' => ['nullable', 'string', 'in:'.implode(',', array_keys($field['options']))],
                default => array_filter([
                    ! empty($field['required']) ? 'required' : 'nullable',
                    'string',
                    'max:5000',
                ]),
            };
        }

        return $rules;
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\ModelProduct;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ModelController extends Controller
{
    public function index()
    {
        $models = ModelProduct::latest()->get();
        return view('models.index', compact('models'));
    }

    public function create()
    {
        return view('models.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50|unique:models,name',
            'description' => 'nullable|string',
        ], [
            'name.required' => 'សូមបញ្ចូលឈ្មោះ Model!',
            'name.unique' => 'ឈ្មោះ Model នេះមានរួចហើយ!',
        ]);

        ModelProduct::create([
            'name' => $request->name,
            'description' => $request->description,
            'active' => $request->has('active') ? $request->active : 1,
        ]);

        return redirect()->route('models.index')->with('success', 'បង្កើត Model ថ្មីជោគជ័យ!');
    }

    public function edit(ModelProduct $model)
    {
        return view('models.edit', compact('model'));
    }

    public function update(Request $request, ModelProduct $model)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique('models', 'name')->ignore($model->id)],
            'description' => 'nullable|string',
        ], [
            'name.required' => 'សូមបញ្ចូលឈ្មោះ Model!',
            'name.unique' => 'ឈ្មោះ Model នេះមានរួចហើយ!',
        ]);

        $model->update([
            'name' => $request->name,
            'description' => $request->description,
            'active' => $request->has('active') ? $request->active : 0,
        ]);

        return redirect()->route('models.index')->with('success', 'កែប្រែ Model ជោគជ័យ!');
    }

    public function destroy(ModelProduct $model)
    {
        $model->delete();
        return redirect()->route('models.index')->with('success', 'លុប Model ជោគជ័យ!');
    }
}
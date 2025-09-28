<?php

namespace Modules\Marketplace\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePluginRequest extends FormRequest
{
    public function authorize()
    {
        // Only authenticated users (and possibly developers) can submit
        return auth()->check();
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:191',
            'version' => 'nullable|string|max:50',
            'author_name' => 'required|string|max:191',
            'author_email' => 'required|email|max:191',
            'description' => 'nullable|string|max:2000',
            'source_url' => 'nullable|url|max:2000', // require either a ZIP upload or a source_url
            'source_zip' => 'nullable|file|mimes:zip|max:51200', // max 50MB
            'icon' => 'nullable|image|mimes:png,jpg,jpeg,svg|max:2048',
            'slug' => 'nullable|alpha_dash|max:100|unique:plugins_metadata,slug',
            'pricing_type' => 'required|in:free,one_time,subscription',
            'price' => 'nullable|numeric|min:0',
            'currency' => 'required_with:price|string|max:10',
            'billing_interval' => 'nullable|in:monthly,yearly',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if (!$this->file('source_zip') && !$this->input('source_url')) {
                $validator->errors()->add('source_zip', 'You must provide either a source URL or a ZIP upload.');
            }
        });
    }
}

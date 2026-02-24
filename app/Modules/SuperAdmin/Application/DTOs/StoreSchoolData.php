<?php

namespace App\Modules\SuperAdmin\Application\DTOs;

use Illuminate\Http\Request;

class StoreSchoolData
{
    public function __construct(
        public readonly string $name,
        public readonly string $subdomain,
        public readonly string $udise_code,
        public readonly string $admin_first_name,
        public readonly string $admin_last_name,
        public readonly string $admin_email,
        public readonly string $admin_password,
        public readonly string $plan_id,
        public readonly array $address = [],
        public readonly array $contact_info = []
    ) {}

    public static function fromRequest(Request $request): self
    {
        // Add robust validation here or use a FormRequest before DTO casting.
        $request->validate([
            'name' => 'required|string|max:255',
            'subdomain' => 'nullable|string|max:50|alpha_dash', // Made nullable manually
            'udise_code' => 'required|string|max:100|unique:schools,udise_code',
            'admin_first_name' => 'required|string|max:255',
            'admin_last_name' => 'required|string|max:255',
            'admin_email' => 'required|email|max:255|unique:users,email',
            'admin_password' => 'required|string|min:8',
            'plan_id' => 'required|string|exists:plans,id',
            'address' => 'nullable|array',
            'contact_info' => 'nullable|array',
        ]);

        $subdomain = $request->input('subdomain');
        if (empty($subdomain) || $subdomain === 'placeholder') {
            $subdomain = \Illuminate\Support\Str::slug($request->input('name')) . '-' . strtolower(\Illuminate\Support\Str::random(4));
        }

        return new self(
            name: $request->input('name'),
            subdomain: $subdomain,
            udise_code: $request->input('udise_code'),
            admin_first_name: $request->input('admin_first_name'),
            admin_last_name: $request->input('admin_last_name'),
            admin_email: $request->input('admin_email'),
            admin_password: $request->input('admin_password'),
            plan_id: $request->input('plan_id'),
            address: $request->input('address', []),
            contact_info: $request->input('contact_info', [])
        );
    }
}

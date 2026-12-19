@props(['student' => null])

<div class="space-y-4">
    <x-form-input name="name" label="Name" :value="$student?->name" />
    <x-form-input name="email" label="Email" type="email" :value="$student?->email" />
    <x-form-input name="phone" label="Phone" :value="$student?->phone" />

    {{-- Keep any extra fields (select/textarea/checkbox) you already have here --}}
</div>
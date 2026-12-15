
@props(['student'])

<div class="space-y-5">

    {{-- Student Name --}}
    <x-form-input
        name="name"
        label="Name"
        type="text"
        :value="$student->name"
    />

    {{-- Student Email --}}
    <x-form-input
        name="email"
        label="Email"
        type="email"
        :value="$student->email"
    />

    {{-- Student Phone --}}
    <x-form-input
        name="phone"
        label="Phone"
        type="text"
        :value="$student->phone"
    />

    {{-- Student Address --}}
    <x-form-textarea
        name="address"
        label="Address"
        :value="$student->address"
    />

    {{-- Student Date of Birth --}}
    <x-form-input
        name="date_of_birth"
        label="Date of Birth"
        type="date"
        :value="$student->date_of_birth?->format('Y-m-d')"
    />

</div>

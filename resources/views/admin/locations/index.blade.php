
@extends('layouts.admin')

@section('content')
<div class="p-6 bg-gray-50 min-h-screen">

    {{-- Header --}}
    <div class="flex flex-wrap justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Location Management
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Manage counties, sub-counties, wards and areas.
            </p>
        </div>
    </div>

    {{-- Notifications --}}
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Tabs --}}
    <div class="flex flex-wrap gap-2 mb-6">
        @foreach([
            'county' => 'Counties',
            'subcounty' => 'Sub-counties',
            'ward' => 'Wards',
            'area' => 'Areas'
        ] as $key => $label)

            <a href="{{ route('admin.locations.index', ['type' => $key]) }}"
               class="px-5 py-3 rounded-lg font-medium text-sm
               {{ $type === $key
                    ? 'bg-emerald-600 text-white'
                    : 'bg-white text-gray-600 border hover:bg-gray-100' }}">
                {{ $label }}
            </a>

        @endforeach
    </div>

    {{-- Add Location --}}
    <div class="bg-white rounded-xl shadow-sm border p-6 mb-6">

        <h2 class="font-semibold text-lg text-gray-800 mb-5">
            Add {{ ucfirst($type) }}
        </h2>

        <form action="{{ route('admin.locations.store') }}"
              method="POST"
              class="grid grid-cols-1 md:grid-cols-3 gap-4">

            @csrf

            <input type="hidden" name="type" value="{{ $type }}">

            @if($type === 'county')

                <div>
                    <label class="block text-sm font-medium mb-2">
                        County Name
                    </label>
                    <input type="text" name="name"
                           placeholder="e.g. Nairobi"
                           required
                           class="w-full border rounded-lg p-3">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">
                        County Code (Optional)
                    </label>
                    <input type="text" name="code"
                           placeholder="e.g. 047"
                           class="w-full border rounded-lg p-3">
                </div>

            @elseif($type === 'subcounty')

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Select County
                    </label>
                    <select name="county_id" required
                            class="w-full border rounded-lg p-3">
                        <option value="">Choose County</option>
                        @foreach($counties as $county)
                            <option value="{{ $county->id }}">
                                {{ $county->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Sub-county Name
                    </label>
                    <input type="text" name="name" required
                           placeholder="e.g. Westlands"
                           class="w-full border rounded-lg p-3">
                </div>

            @elseif($type === 'ward')

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Select Sub-county
                    </label>
                    <select name="sub_county_id" required
                            class="w-full border rounded-lg p-3">
                        <option value="">Choose Sub-county</option>
                        @foreach($subCounties as $subCounty)
                            <option value="{{ $subCounty->id }}">
                                {{ $subCounty->name }} -
                                {{ $subCounty->county->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Ward Name
                    </label>
                    <input type="text" name="name" required
                           placeholder="Enter ward name"
                           class="w-full border rounded-lg p-3">
                </div>

            @elseif($type === 'area')

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Select Ward
                    </label>
                    <select name="ward_id" required
                            class="w-full border rounded-lg p-3">
                        <option value="">Choose Ward</option>
                        @foreach($wards as $ward)
                            <option value="{{ $ward->id }}">
                                {{ $ward->name }} -
                                {{ $ward->subCounty->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Area Name
                    </label>
                    <input type="text" name="name" required
                           placeholder="e.g. Parklands"
                           class="w-full border rounded-lg p-3">
                </div>

            @endif

            <div class="flex items-end">
                <button type="submit"
                        class="bg-emerald-600 hover:bg-emerald-700
                               text-white px-6 py-3 rounded-lg w-full">
                    <i class="fas fa-plus mr-2"></i>
                    Add {{ ucfirst($type) }}
                </button>
            </div>

        </form>
    </div>

    {{-- Location Listing --}}
    <div class="bg-white rounded-xl shadow-sm border overflow-hidden">

        <div class="p-5 border-b">
            <h2 class="font-semibold text-gray-800">
                {{ ucfirst($type) }} List
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="p-4">Name</th>

                        @if($type !== 'county')
                            <th class="p-4">Parent Location</th>
                        @endif

                        <th class="p-4">Status</th>
                        <th class="p-4">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @php
                        $items = match($type) {
                            'county' => $counties,
                            'subcounty' => $subCounties,
                            'ward' => $wards,
                            'area' => $areas,
                        };
                    @endphp

                    @forelse($items as $item)

                        <tr class="hover:bg-gray-50">

                            <td class="p-4 font-medium text-gray-800">
                                {{ $item->name }}
                                @if($type === 'county' && $item->code)
                                    <span class="text-gray-400 text-xs">
                                        ({{ $item->code }})
                                    </span>
                                @endif
                            </td>

                            @if($type !== 'county')
                                <td class="p-4 text-gray-500">
                                    @if($type === 'subcounty')
                                        {{ $item->county->name }}
                                    @elseif($type === 'ward')
                                        {{ $item->subCounty->name }}
                                    @elseif($type === 'area')
                                        {{ $item->ward->name }}
                                    @endif
                                </td>
                            @endif

                            <td class="p-4">
                                <span class="px-3 py-1 rounded-full text-xs
                                    {{ $item->is_active
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-gray-100 text-gray-600' }}">
                                    {{ $item->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                            <td class="p-4">
                                <div class="flex gap-3">

                                    <button type="button"
                                        onclick="editLocation(
                                            {{ $item->id }},
                                            @js($item->name),
                                            @js($type),
                                            @js($item->code ?? '')
                                        )"
                                        class="text-blue-600 hover:text-blue-800">
                                        <i class="fas fa-edit"></i>
                                    </button>

                                    <form method="POST"
                                          action="{{ route(
                                              'admin.locations.destroy',
                                              [$type, $item->id]
                                          ) }}"
                                          onsubmit="return confirm('Delete this location?')">
                                        @csrf
                                        @method('DELETE')

                                        <button class="text-red-600 hover:text-red-800">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="4"
                                class="p-8 text-center text-gray-400">
                                No locations have been added yet.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="p-4">
            {{ $items->appends(['type' => $type])->links() }}
        </div>

    </div>
</div>

{{-- Edit Modal --}}
<div id="editModal"
     class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">

    <div class="bg-white rounded-xl p-6 w-full max-w-md mx-4">

        <h2 class="text-lg font-bold mb-5">Edit Location</h2>

        <form id="editForm" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">
                    Location Name
                </label>

                <input type="text" id="editName" name="name"
                       required class="w-full border rounded-lg p-3">
            </div>

            <div id="countyCodeField" class="mb-4 hidden">
                <label class="block text-sm font-medium mb-2">
                    County Code
                </label>
                <input type="text" id="editCode" name="code"
                       class="w-full border rounded-lg p-3">
            </div>

            <div class="flex justify-end gap-3">
                <button type="button"
                        onclick="closeModal()"
                        class="px-4 py-2 border rounded-lg">
                    Cancel
                </button>

                <button type="submit"
                        class="bg-emerald-600 text-white px-5 py-2 rounded-lg">
                    Save Changes
                </button>
            </div>

        </form>
    </div>
</div>

<script>
function editLocation(id, name, type, code) {
    const form = document.getElementById('editForm');

    form.action = `/admin/locations/${type}/${id}`;

    document.getElementById('editName').value = name;
    document.getElementById('editCode').value = code;

    document.getElementById('countyCodeField')
        .classList.toggle('hidden', type !== 'county');

    const modal = document.getElementById('editModal');

    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeModal() {
    const modal = document.getElementById('editModal');

    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>

@endsection

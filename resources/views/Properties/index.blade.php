@extends('layouts.app')
@section('title', 'Properties')

@section('content')
<a href="{{ route('properties.create') }}" class="mb-4 inline-block bg-indigo-600 text-white px-4 py-2 rounded">+ Add Property</a>

<table class="min-w-full bg-white rounded shadow">
  <thead>
    <tr class="bg-indigo-600 text-white">
      <th class="py-2 px-4 text-left">Name</th>
      <th class="py-2 px-4 text-left">Address</th>
      <th class="py-2 px-4 text-left">Rooms</th>
      <th class="py-2 px-4 text-left">Rent</th>
      <th class="py-2 px-4 text-left">Status</th>
      <th class="py-2 px-4 text-left">Actions</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($properties as $property)
    <tr class="border-b">
      <td class="py-2 px-4">{{ $property->name }}</td>
      <td class="py-2 px-4">{{ $property->address }}</td>
      <td class="py-2 px-4">{{ $property->rooms }}</td>
      <td class="py-2 px-4">${{ $property->rent_amount }}</td>
      <td class="py-2 px-4 capitalize">{{ $property->status }}</td>
      <td class="py-2 px-4">
        <a href="{{ route('properties.edit', $property) }}" class="text-blue-600">Edit</a>
        <form action="{{ route('properties.destroy', $property) }}" method="POST" class="inline">
          @csrf @method('DELETE')
          <button class="text-red-600 ml-2" onclick="return confirm('Delete this property?')">Delete</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
@endsection

@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-6 max-w-3xl">
    <form method="POST" action="{{ route('ai.generate') }}">
        @csrf
        <label for="prompt" class="block mb-2 font-semibold">Enter a Blog Title:</label>
        <input type="text" name="prompt" id="prompt" class="border w-full p-2 mb-4" required value="{{ old('prompt') }}">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2">Generate</button>
    </form>

    @error('error')
        <div class="text-red-600 mt-4">{{ $message }}</div>
    @enderror

    @isset($output)
        <div class="mt-6 p-4 border bg-gray-50">
            <h2 class="text-xl font-semibold mb-2">Generated Blog Post:</h2>
            <textarea class="w-full p-2 border" rows="15">{{ $output }}</textarea>
        </div>
    @endisset
</div>
@endsection
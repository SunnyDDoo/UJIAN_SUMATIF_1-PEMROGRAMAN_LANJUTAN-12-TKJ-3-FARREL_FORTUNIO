
<style>
    .md\:flex {
        display: flex;
    }

    .md\:w-1\/3 {
        width: 33.33%;
    }

    .md\:w-2\/3 {
        width: 66.67%;
    }

    .md\:p-8 {
        padding: 2rem;
    }

    .md\:mt-6 {
        margin-top: 1.5rem;
    }
</style>


@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="md:flex">
                <div class="md:w-1/3">
                    <img src="{{ $student['foto'] }}" alt="{{ $student['nama'] }}" class="w-full h-full object-cover">
                </div>
                <div class="p-8 md:w-2/3">
                    <h1 class="text-2xl font-bold text-gray-800">{{ $student['nama'] }}</h1>
                    <p class="text-gray-600">{{ $student['kelas'] }}</p>
                    
                    <div class="mt-6">
                        <h2 class="text-lg font-semibold text-gray-700">Username</h2>
                        <p class="text-gray-600">{{ $student['username'] }}</p>
                        
                        <h2 class="text-lg font-semibold text-gray-700 mt-4">Hobby</h2>
                        <p class="text-gray-600">{{ $student['hobi'] }}</p>
                        
                        <h2 class="text-lg font-semibold text-gray-700 mt-4">About</h2>
                        <p class="text-gray-600">{{ $student['deskripsi'] }}</p>
                    </div>
                    
                    <div class="mt-8">
                        <a href="{{ route('students.index') }}" 
                            class="inline-block px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition-colors duration-300">
                            Back to List
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
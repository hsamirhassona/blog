<x-app-layout>
<form action="/posts" method="post">
    @csrf

    <input type="text" name="title" placeholder="title" value="{{ old('title') }}">
    <br>
    <input type="text" name="body" placeholder="body" value="{{ old('title')}}"><br>
    <input type="submit" value="Add Post" class="border-2 border-black bg-white px-5 py-3 font-semibold text-black shadow-[4px_4px_0_0] hover:bg-yellow-300 focus:ring-2 focus:ring-yellow-300 focus:outline-0">

</form>
<ul>
@foreach ($errors->all() as $error )
        <li> {{ $error }}</li>
    
@endforeach

</ul>
</x-app-layout>
<x-app-layout>



<form action="/posts/{{ $post->id}}" method="post">
    @csrf
    @method("put")
    <input type="text" name="title" placeholder="title" value="{{ $post->title}}"><br>
    <input type="text" name="body" placeholder="body" value="{{ $post->body }}"><br>
    <input type="submit" value="Update Post" class="border-2 border-black bg-white px-5 py-3 font-semibold text-black shadow-[4px_4px_0_0] hover:bg-yellow-300 focus:ring-2 focus:ring-yellow-300 focus:outline-0">

</form>
</x-app-layout>

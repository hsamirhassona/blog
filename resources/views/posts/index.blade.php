<x-app-layout>
  
<div class="overflow-x-auto">
  <table class="min-w-full divide-y-2 divide-gray-200">
    <thead class="ltr:text-left rtl:text-right">
      <tr class="*:font-medium *:text-gray-900">
        <th class="px-3 py-2 whitespace-nowrap">ID</th>
        <th class="px-3 py-2 whitespace-nowrap">Title</th>
        <th class="px-3 py-2 whitespace-nowrap">Body</th>
        <th class="px-3 py-2 whitespace-nowrap">Created By</th>
      </tr>
    </thead>

    <tbody class="divide-y divide-gray-200">
        @foreach ($posts as $post)
      <tr class="*:text-gray-900 *:first:font-medium">
        <td class="px-3 py-2 whitespace-nowrap"> {{ $post->id }}</td>
        <td class="px-3 py-2 whitespace-nowrap"> {{ $post->title }}</td>
        <td class="px-3 py-2 whitespace-nowrap"> {{ $post->body}}</td>
        <td class="px-3 py-2 whitespace-nowrap"> {{ $post->user->name }}</td>
        <td><a class="border-2 border-black bg-white px-5 py-3 font-semibold text-black shadow-[4px_4px_0_0] hover:bg-yellow-300 focus:ring-2 focus:ring-yellow-300 focus:outline-0" href="/posts/{{ $post["id"] }}">view
</a></td>
       <td><a href="/posts/{{ $post['id'] }}/edit">Edit</a></td>
        <td>
            <form action="/posts/{{ $post['id'] }}" method="post">
              @method("delete")
              @csrf
              <input type="submit" value="delete">
            </form>
        </td>
    </tr>
      @endforeach
    
    </tbody>
  </table>
</div>
</x-app-layout>
<x-layout>
   @foreach ( $fakultas as $item)
      <p>{{$item->name}}</p>
      <p>{{$item->dekan}}</p>
      <p>{{$item->id}}</p>
   @endforeach
   <a href="/fakultas/create">
      <h1>List Fakultas</h1>
   </a>
   <a href="/edit-fakultas">
      <h1>Edit Fakultas</h1>
   </a>
</x-layout>

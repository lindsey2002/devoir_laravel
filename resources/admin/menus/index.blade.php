
<a href="{{ route('menus.create') }}">Ajouter</a>
@foreach($menus as $menu)
  <div>{{ $menu->name }}</div>
@endforeach

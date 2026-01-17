
<form method="POST" action="/order">
@csrf
@foreach($menus as $menu)
  <h3>{{ $menu->name }} - {{ $menu->price }}</h3>
  <input type="number" name="menus[{{ $menu->id }}]" min="0">
@endforeach
<button>Commander</button>
</form>

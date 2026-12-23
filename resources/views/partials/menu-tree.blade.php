@foreach ($menu as $grup => $m)
  <li class="{{ $s1 === $grup ? 'active treeview' : 'treeview' }}">
    <a href="#">
      <i class="fa {{ $m['icon'] }}"></i>
      <span>{{ $m['label'] }}</span>
      <span class="pull-right-container">
        <i class="fa fa-angle-left pull-right"></i>
      </span>
    </a>
    <ul class="treeview-menu">
      @foreach ($m['items'] as $slug => $label)
        @php $aktif = $s1 === $grup && $s2 === $slug; @endphp
        <li @if ($aktif) class="active" @endif>
          <a href="{{ url($grup.'/'.$slug) }}"><i class="fa {{ $aktif ? 'fa-circle' : 'fa-circle-o' }}"></i> {{ $label }}</a>
        </li>
      @endforeach
    </ul>
  </li>
@endforeach

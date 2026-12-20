@props(['status'])

<span class="badge status-{{ $status->value }} sp">{{ $status->label() }}</span>

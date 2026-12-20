@props(['category'])

<span {{ $attributes->class(['category-chip', 'category-'.$category->value]) }}>
    <i class="ph ph-{{ $category->icon() }}" aria-hidden="true"></i>
    <span class="sp">{{ $category->label() }}</span>
</span>

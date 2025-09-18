<div 
    class="scroll-animate" 
    data-animate="{{ $animationType }}" 
    data-delay="{{ $delay }}"
    {{ $stagger ? 'data-stagger' : '' }}
    style="{{ $stagger ? '--stagger-delay: ' . $delay . ';' : '' }}"
>
    {{ $slot }}
</div>


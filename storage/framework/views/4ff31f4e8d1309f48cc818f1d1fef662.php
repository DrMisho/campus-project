<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['dark' => false, 'size' => 'md']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['dark' => false, 'size' => 'md']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $iconClass = match ($size) {
        'sm' => 'h-7 w-7',
        'lg' => 'h-10 w-10',
        default => 'h-8 w-8',
    };
    $textClass = match ($size) {
        'sm' => 'text-lg',
        'lg' => 'text-2xl',
        default => 'text-xl',
    };
?>

<span <?php echo e($attributes->merge(['class' => 'inline-flex items-center gap-2.5 whitespace-nowrap shrink-0 select-none'])); ?>>
    <svg class="<?php echo e($iconClass); ?> shrink-0" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path d="M18 2.5L5.5 7.4V17.1C5.5 25.2 10.9 31.8 18 33.8C25.1 31.8 30.5 25.2 30.5 17.1V7.4L18 2.5Z"
              fill="<?php echo e($dark ? '#1E3A5F' : '#0F294A'); ?>"
              stroke="<?php echo e($dark ? '#14B8A6' : '#0D9488'); ?>"
              stroke-width="1.6"/>
        <path d="M18 9.2L10 13.1L18 17L26 13.1L18 9.2Z" fill="#14B8A6"/>
        <path d="M13.2 15.8V19.4C13.2 21 15.4 22.3 18 22.3C20.6 22.3 22.8 21 22.8 19.4V15.8"
              stroke="#FFFFFF"
              stroke-width="1.6"
              stroke-linecap="round"/>
        <path d="M14.3 25.2L16.9 27.7L22.2 22.4"
              stroke="#14B8A6"
              stroke-width="2.2"
              stroke-linecap="round"
              stroke-linejoin="round"/>
    </svg>
    <span class="font-display font-bold tracking-tight <?php echo e($textClass); ?>">
        <span class="<?php echo e($dark ? 'text-white' : 'text-navy-900'); ?>">Edu</span><span class="<?php echo e($dark ? 'text-verity-500' : 'text-verity-600'); ?>">Verity</span>
    </span>
</span>
<?php /**PATH /app/applet/resources/views/components/brand-logo.blade.php ENDPATH**/ ?>
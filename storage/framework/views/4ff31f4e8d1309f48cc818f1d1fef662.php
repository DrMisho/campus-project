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
        'sm' => 'h-8 w-8',
        'lg' => 'h-11 w-11',
        default => 'h-9 w-9',
    };
    $textClass = match ($size) {
        'sm' => 'text-lg',
        'lg' => 'text-2xl',
        default => 'text-xl',
    };
?>

<span <?php echo e($attributes->merge(['class' => 'inline-flex items-center gap-2.5 whitespace-nowrap shrink-0 select-none'])); ?>>
    <svg class="<?php echo e($iconClass); ?> shrink-0" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        
        <rect x="2" y="2" width="36" height="36" rx="10"
              fill="<?php echo e($dark ? '#163254' : '#0F294A'); ?>"
              stroke="<?php echo e($dark ? '#2DD4BF' : '#0D9488'); ?>"
              stroke-opacity="<?php echo e($dark ? '0.45' : '0.25'); ?>"
              stroke-width="1.5"/>

        
        <path d="M20 9.5L31 15L20 20.5L9 15L20 9.5Z"
              fill="#FFFFFF"/>

        
        <path d="M29 16.2V22.8"
              stroke="#14B8A6"
              stroke-width="2"
              stroke-linecap="round"/>
        <circle cx="29" cy="24.3" r="1.7" fill="#14B8A6"/>

        
        <path d="M13 18.4V24.2C13 24.2 15.8 27.5 20 27.5C24.2 27.5 27 24.2 27 24.2V18.4L20 21.9L13 18.4Z"
              fill="#14B8A6"/>

        
        <path d="M20 21.9V27.4"
              stroke="<?php echo e($dark ? '#163254' : '#0F294A'); ?>"
              stroke-width="1.3"
              stroke-linecap="round"
              stroke-opacity="0.45"/>
    </svg>

    <span class="font-display font-extrabold tracking-tight <?php echo e($textClass); ?>">
        <span class="<?php echo e($dark ? 'text-verity-500' : 'text-verity-600'); ?>">C</span><span class="<?php echo e($dark ? 'text-white' : 'text-navy-900'); ?>">Quest</span>
    </span>
</span>
<?php /**PATH /app/applet/resources/views/components/brand-logo.blade.php ENDPATH**/ ?>
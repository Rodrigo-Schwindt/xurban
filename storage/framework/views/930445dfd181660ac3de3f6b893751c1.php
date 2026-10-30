<?php
    $seo = $seo ?? \App\Support\Seo::forCurrentRoute([
        'title' => $pageTitleOverride ?? $title ?? null,
        'description' => $metaDescriptionOverride ?? null,
        'keywords' => $metaKeywordsOverride ?? null,
        'robots' => $robots ?? null,
    ]);
?>

<title><?php echo e($seo['title']); ?></title>
<meta name="description" content="<?php echo e($seo['description']); ?>">
<meta name="keywords" content="<?php echo e($seo['keywords']); ?>">
<meta name="robots" content="<?php echo e($seo['robots']); ?>">
<link rel="canonical" href="<?php echo e($seo['canonical']); ?>">

<meta property="og:locale" content="es_AR">
<meta property="og:type" content="<?php echo e($seo['type']); ?>">
<meta property="og:site_name" content="<?php echo e($seo['site_name']); ?>">
<meta property="og:title" content="<?php echo e($seo['title']); ?>">
<meta property="og:description" content="<?php echo e($seo['description']); ?>">
<meta property="og:url" content="<?php echo e($seo['canonical']); ?>">
<meta property="og:image" content="<?php echo e($seo['image']); ?>">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo e($seo['title']); ?>">
<meta name="twitter:description" content="<?php echo e($seo['description']); ?>">
<meta name="twitter:image" content="<?php echo e($seo['image']); ?>">

<link rel="icon" href="<?php echo e(asset('favicon.ico')); ?>" sizes="any">
<link rel="icon" href="<?php echo e(asset('favicon.png')); ?>" type="image/png">
<link rel="apple-touch-icon" href="<?php echo e(asset('favicon.png')); ?>">
<meta name="theme-color" content="#141832">
<?php /**PATH C:\Users\Nicolas osole\Desktop\xurban\resources\views/partials/seo.blade.php ENDPATH**/ ?>
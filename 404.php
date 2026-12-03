<?php $base=rtrim(dirname($_SERVER['SCRIPT_NAME']),'/').'/'; http_response_code(404); $title='Page not found'; require __DIR__.'/inc/header.php'; ?>
<div class="card p-10 text-center max-w-lg mx-auto"><div class="text-7xl">🪵</div><h1 class="font-serif text-3xl font-bold mt-3">404 – Page not found</h1><p class="text-stone-500 mt-2">Looks like this page wandered off. Let's get you back to something lovely.</p><a href="<?=$base?>index.php" class="btn mt-5">Back to shop</a></div>
<?php require __DIR__.'/inc/footer.php';

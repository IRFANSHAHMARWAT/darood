<?php require __DIR__ . '/partials/header.php'; ?>

<div class="max-w-md mx-auto bg-white p-6 rounded shadow mt-16">
    <h2 class="text-xl font-bold mb-4 text-center">رجسٹر کریں</h2>

    <?php if (!empty($error)): ?>
        <div class="bg-red-100 text-red-700 p-2 mb-4 rounded"><?=htmlspecialchars($error)?></div>
    <?php endif; ?>

    <form method="post" action="/?url=register">
        <label class="block mb-2">نام</label>
        <input type="text" name="name" class="w-full p-2 border rounded mb-3" required>

        <label class="block mb-2">ای میل</label>
        <input type="email" name="email" class="w-full p-2 border rounded mb-3" required>

        <label class="block mb-2">پاس ورڈ</label>
        <input type="password" name="password" class="w-full p-2 border rounded mb-3" required>

        <label class="block mb-2">پاس ورڈ دوبارہ لکھیں</label>
        <input type="password" name="password2" class="w-full p-2 border rounded mb-3" required>

        <button type="submit" class="w-full bg-green-600 text-white py-2 rounded">رجسٹر</button>
    </form>

    <p class="mt-4 text-sm text-center">
        پہلے سے اکاؤنٹ ہے؟ <a href="/?url=login" class="text-green-600">لاگ ان کریں</a>
    </p>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>

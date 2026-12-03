<?php
$title='Woodpecker'; require 'inc/header.php'; $pg=$_GET['p']??'about';
function ph($t,$s=''){echo '<div class="text-center mb-10"><h1 class="font-serif text-4xl tracking-wide">'.$t.'</h1>'.($s?'<p class="text-stone-500 mt-2">'.$s.'</p>':'').'</div>';}
?><div class="max-w-3xl mx-auto">
<?php if($pg==='privacy'): ph('Privacy Policy','How we treat your information'); ?>
 <div class="space-y-4 text-stone-600"><p>We collect only what is needed to run your account and deliver your orders: your name, email, phone number and delivery address.</p><p>Passwords are stored in a hashed form and are never visible to our team. We do not sell your information to anyone.</p><p>You can update your details any time from your profile page.</p></div>
<?php elseif($pg==='terms'): ph('Terms &amp; Conditions','Please read before shopping'); ?>
 <div class="space-y-4 text-stone-600"><p>Prices are shown in Indian Rupees and include all taxes. Delivery is free. Orders can be cancelled while they are still in Pending status.</p><p>Product photos are for illustration; actual colour and finish may vary slightly. Coupon codes cannot be combined and may expire without notice.</p></div>
<?php elseif($pg==='contact'): ph('Help Center','Questions about a product or an order? Leave your number and we will call you.'); ?>
 <form method="post" action="callback.php" class="space-y-3"><?=tok().field('back','/'.ltrim($_SERVER['REQUEST_URI'],'/'))?>
  <select name="topic" class="inp"><?php foreach(['Product Enquiry','Order / Delivery','Service Request','Suggestion / Feedback','Other'] as $t)echo "<option>$t</option>"; ?></select>
  <input name="name" class="inp" placeholder="Your name" value="<?=e(user()['name']??'')?>" required><input name="phone" class="inp" placeholder="Phone number" value="<?=e(user()['phone']??'')?>" required>
  <textarea name="message" rows="4" class="inp" placeholder="How can we help?"></textarea><button class="btn w-full">Request a callback</button></form>
<?php else: ph('Our Story','Furniture and decor, thoughtfully chosen'); ?>
 <div class="space-y-14">
 <section id="story"><h2 class="font-serif text-2xl mb-2">Where it began</h2><p class="text-stone-600">Woodpecker started with a simple idea: a home should feel personal, warm and well made. We bring together furniture, lighting and decor that blend natural materials with a modern, uncluttered look.</p></section>
 <section id="craft"><h2 class="font-serif text-2xl mb-2">Craftsmanship</h2><p class="text-stone-600">We favour solid woods, woven natural fibres, ceramics and metals with honest finishes. Each piece is chosen for how well it is made and how long it will last.</p></section>
 <section id="quality"><h2 class="font-serif text-2xl mb-2">Quality, checked</h2><p class="text-stone-600">Every product is reviewed before it is listed, and our customers' ratings help the best pieces rise to the top.</p></section></div>
<?php endif; ?></div>
<?php require 'inc/footer.php';

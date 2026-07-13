<?php
$artists = is_array($artists ?? null) ? $artists : [];
?>
<div class="grid-artists grid grid-cols-2 gap-0.5 bg-neutral-950 px-5 pb-15 md:px-6 lg:grid-cols-3 lg:px-12 lg:pb-20">
<?php foreach ($artists as $artist): ?>
  <?php component('cards/artist', ['artist' => $artist]); ?>
<?php endforeach; ?>
</div>

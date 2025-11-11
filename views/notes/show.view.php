<?php require "views/partials/head.php" ?> 
<?php require "views/partials/nav.php" ?>
<?php include "views/partials/banner.php" ?>

  <main>
    <div   class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
      <!-- Your content -->
       <p class="mb-6">
        <a href="/lara-blog/notes" class="text-blue-500 underline">Go Back ...</a>
       </p>
        <p><?= htmlspecialchars($note['body']) ?></p>
          
    </div>
  </main>
<?php include "views/partials/footer.php"; ?>


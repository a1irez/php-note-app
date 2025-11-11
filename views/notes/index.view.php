<?php require "views/partials/head.php" ?> 
<?php require "views/partials/nav.php" ?>
<?php include "views/partials/banner.php" ?>

  <main>
    <div   class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
      <ul>
        <?php foreach($notes as $note) : ?>
          <li>
            <a href="/lara-blog/note?id=<?= $note['id'] ?>" class="text-blue-500 hover:underline">
            <?= htmlspecialchars($note['body']) ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
      <p class="mt-6">
        <a href="/lara-blog/notes/create" class="text-blue-500 hover:underline">Create New Note</a>
      </p>
    </div>
  </main>
  
<?php include "views/partials/footer.php"; ?>


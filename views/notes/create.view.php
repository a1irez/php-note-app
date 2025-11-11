<?php require "views/partials/head.php" ?> 
<?php require "views/partials/nav.php" ?>
<?php include "views/partials/banner.php" ?>

  <main>
    <div class="mt-6 ml-6 w-full md:w-1/2 bg-white p-6 sm:p-8 rounded-xl shadow-lg border border-gray-200">  
            <form method="POST">
                <div class="space-y-8">
                    <!-- Form Field Group -->
                    <div class="grid grid-cols-1 gap-y-6">
                        <!-- Textarea Field -->
                        <div class="col-span-full">
                            <label for="body" class="block text-lg font-bold leading-6 text-gray-700 mb-1">
                                Message Body
                            </label>
                            <div class="mt-2">
                                <!-- The textarea itself remains w-full relative to its new parent (w-1/2) -->
                                <textarea id="body" name="body" rows="6" 
                                    class="block w-full rounded-lg border-2 border-gray-300 px-4 py-2 text-base text-gray-900 placeholder:text-gray-400 
                                           focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out" 
                                    placeholder="Here's an idea for a note..."
                                ><?= $_POST['body'] ?? '' ?></textarea>
                            </div>
                            <?php if(isset($err['body'])): ?>
                                <p class="text-red-500 text-xs mt-2"><?= $err['body'] ?></p>
                            <?php endif ?>
                        </div>
                    </div>
                </div>
                <!-- Submit Button -->
                <div class="mt-6 flex items-center justify-end">
                    <button type="submit" 
                            class="rounded-lg bg-indigo-600 px-4 py-2 text-base font-semibold text-white shadow-md 
                                   hover:bg-indigo-700 transition duration-150 ease-in-out 
                                   focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Save
                    </button>
                </div>
            </form>
        </div>
  </main>
  
<?php include "views/partials/footer.php"; ?>
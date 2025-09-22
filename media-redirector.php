<?php
/**
 * Plugin Name: Media Redirector
 * Description: Redirect specific media file URLs to another file (Temporary 302 Redirect). Non-tech friendly UI. Automatically updates .htaccess.
 * Version: 1.0
 * Author: Hash Agile Technology
 */

if (!defined('ABSPATH'))
   exit;

// 1. Add admin menu
add_action('admin_menu', function () {
   add_menu_page(
      'Media Redirector',
      'Media Redirector',
      'manage_options',
      'media-redirector',
      'mr_admin_page',
      'dashicons-randomize',
      100
   );
});

// Path to .htaccess
function mr_htaccess_path()
{
   return ABSPATH . '.htaccess';
}

// Update .htaccess with current redirects
function mr_update_htaccess()
{
   $redirects = get_option('mr_redirects', []);

   $htaccess = "# BEGIN Media Redirector\n";
   foreach ($redirects as $src => $tgt) {
      // Use 302 instead of 301
      $htaccess .= "Redirect 302 {$src} {$tgt}\n";
   }
   $htaccess .= "# END Media Redirector\n";

   // Read existing .htaccess
   $ht_path = mr_htaccess_path();
   $current = file_exists($ht_path) ? file_get_contents($ht_path) : '';

   // Remove old Media Redirector block if exists
   $current = preg_replace('/# BEGIN Media Redirector.*# END Media Redirector\n/s', '', $current);

   // Prepend our redirects before WordPress rules
   $current = $htaccess . "\n" . $current;

   file_put_contents($ht_path, $current);
}

// 2. Admin page UI
function mr_admin_page()
{
   if (!current_user_can('manage_options'))
      return;

   $redirects = get_option('mr_redirects', []);

   // Handle delete
   if (isset($_GET['delete'])) {
      $del_key = sanitize_text_field($_GET['delete']);
      if (isset($redirects[$del_key])) {
         unset($redirects[$del_key]);
         update_option('mr_redirects', $redirects);
         mr_update_htaccess(); // update htaccess
         echo '<div class="updated"><p>Redirect deleted!</p></div>';
      }
   }

   // Handle save
   if (isset($_POST['mr_save'])) {
      check_admin_referer('mr_save_redirect', 'mr_nonce');

      $source = sanitize_text_field($_POST['source_url']);
      $target = esc_url_raw($_POST['target_url']);

      $redirects[$source] = $target;
      update_option('mr_redirects', $redirects);
      mr_update_htaccess(); // update htaccess

      echo '<div class="updated"><p>Redirect saved!</p></div>';
   }

   ?>
   <div class="wrap">
      <h1>Media Redirector</h1>
      <form method="post">
         <?php wp_nonce_field('mr_save_redirect', 'mr_nonce'); ?>
         <table class="form-table">
            <tr>
               <th>Source URL (Relative URL)</th>
               <td><input type="text" name="source_url" style="width:400px;" required></td>
            </tr>
            <tr>
               <th>Target URL (Full URL)</th>
               <td><input type="url" name="target_url" style="width:400px;" required></td>
            </tr>
         </table>
         <p><input type="submit" name="mr_save" class="button button-primary" value="Save Redirect"></p>
      </form>

      <h2>Existing Redirects</h2>
      <table class="wp-list-table widefat fixed striped">
         <thead>
            <tr>
               <th>Source</th>
               <th>Target</th>
               <th>Actions</th>
            </tr>
         </thead>
         <tbody>
            <?php foreach ($redirects as $src => $tgt): ?>
               <tr>
                  <td><?php echo esc_html($src); ?></td>
                  <td><?php echo esc_html($tgt); ?></td>
                  <td>
                     <a href="<?php echo admin_url('admin.php?page=media-redirector&delete=' . urlencode($src)); ?>"
                        onclick="return confirm('Are you sure to delete this redirect?');">Delete</a>
                  </td>
               </tr>
            <?php endforeach; ?>
         </tbody>
      </table>
   </div>
   <?php
}

// 3. Intercept media requests and redirect (optional fallback)
add_action('template_redirect', function () {
   $redirects = get_option('mr_redirects', []);
   $request_uri = $_SERVER['REQUEST_URI'];

   if (isset($redirects[$request_uri])) {
      // Use 302 temporary redirect
      wp_redirect($redirects[$request_uri], 302);
      exit;
   }
});

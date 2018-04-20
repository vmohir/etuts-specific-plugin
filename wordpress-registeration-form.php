<?php
//1. Add a new form element...
add_action('register_form', 'myplugin_register_form');
function myplugin_register_form()
{

    $password = (!empty($_POST['password'])) ? trim($_POST['password']) : '';

    ?>
        <p>
            <label for="password"><?php _e('Password', 'etuts-specific-plugin')?><br />
                <input type="password" name="password" id="password" class="input" value="<?php echo esc_attr(wp_unslash($password)); ?>" size="25" /></label>
        </p>
        <?php
}

//2. Add validation. In this case, we make sure password is required.
add_filter('registration_errors', 'myplugin_registration_errors', 10, 3);
function myplugin_registration_errors($errors, $sanitized_user_login, $user_email)
{

    if (empty($_POST['password']) || !empty($_POST['password']) && trim($_POST['password']) == '') {
        $errors->add('password_error', __('<strong>ERROR</strong>: You must enter a password.', 'etuts-specific-plugin'));
    }

    return $errors;
}

//3. Finally, save our extra registration user meta.
add_action('user_register', 'myplugin_user_register');
function myplugin_user_register($user_id)
{
    if (!empty($_POST['password'])) {
        wp_set_password($_POST['password'], $user_id);
    }
}

// auto login after registeration
function auto_login_new_user($user_id)
{
    wp_set_current_user($user_id);
    wp_set_auth_cookie($user_id);
    // You can change home_url() to the specific URL,such as wp_redirect( url );
    wp_redirect(home_url());
    exit;
}
add_action('user_register', 'auto_login_new_user');

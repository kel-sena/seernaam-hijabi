<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function is_admin_logged_in()
{
    if (!get_instance()->session->userdata('admin_login')) {
        redirect('administrator/login');
    }
}
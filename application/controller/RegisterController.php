<?php

/**
 * RegisterController
 * Register new user. Only admins (user_account_type 7) can create new accounts.
 */
class RegisterController extends Controller
{
    /**
     * Construct this object by extending the basic Controller class.
     * The admin check applies to the entire controller, so register_action can't be called directly either.
     */
    public function __construct()
    {
        parent::__construct();

        // only admins (= users that have role type 7) may register new users
        Auth::checkAdminAuthentication();
    }

    /**
     * Register page
     * Show the register form (admins only, see constructor)
     */
    public function index()
    {
        $this->View->render('register/index');
    }

    /**
     * Register page action
     * POST-request after form submit. The admin stays logged in and goes back to the register form.
     */
    public function register_action()
    {
        RegistrationModel::registerNewUser();
        Redirect::to('register/index');
    }
}

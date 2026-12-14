<?php

namespace App\Controllers\admin;

use App\Service\AdminService;
use CodeIgniter\Controller;

class ManageController extends Controller
{
    public function __construct()
    {
        helper('cookie');
    }

    /**
     * @title 用户登录
     * @return string
     */
    public function login()
    {
        if ($this->request->getMethod() === 'POST') {
            $config_arr = config("Validation");
            $rules = $config_arr->rules['login']['rules'];
            $errors = $config_arr->rules['login']['errors'];
            if (! $this->validate($rules, $errors)) {
                $err = $this->validator->getErrors();
                $err = array_values($err);

                if ($this->request->isAJAX()) {
                    jsonMessage(false, $err[0]);
                }

                return view("admin/manage/login", ['error' => $err[0]]);
            }
            $param["a_name"] = trim((string) $this->request->getPost("a_name"));
            $param["password"] = $this->request->getPost("a_password") ?? "";
            $param["remember"] = $this->request->getPost("remember") ? 1 : 0;

            try {
                $admin_service = new AdminService();
                $admin_service->adminLogin($param);

                if ($this->request->isAJAX()) {
                    jsonMessage(true, "登录成功");
                }

                return redirect()->to(base_url("admin/index/index"));
            } catch (\Exception $e) {
                $isLoginError = in_array($e->getCode(), [1000007, 100007], true);
                $message = $isLoginError ? $e->getMessage() : '登录服务暂不可用，请稍后重试';

                if (! $isLoginError) {
                    log_message('error', 'Admin login failed: ' . $e->getMessage());
                }

                if ($this->request->isAJAX()) {
                    jsonMessage(false, $message);
                }

                return view("admin/manage/login", ['error' => $message]);
            }
        }

        if (session("a_id")) {
            return redirect()->to(base_url("admin/staff/profile"));
        }

        if (get_cookie("a_serial")) {
            try {
                $admin_service = new AdminService();
                $admin_service->reloadAdmin(get_cookie("a_serial"));

                return redirect()->to(base_url("admin/staff/profile"));
            } catch (\Exception $e) {
                delete_cookie("a_serial");

                return view("admin/manage/login", ['error' => $e->getMessage()]);
            }
        }

        return view("admin/manage/login");
    }
}

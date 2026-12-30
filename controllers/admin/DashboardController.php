<?php

class DashboardController extends BaseController
{
    public function index(): void { $this->render("dashboard", "Trang tổng quan"); }
}

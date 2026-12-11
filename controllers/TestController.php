<?php

class TestController extends Controller
{
    public function index()
    {
        $data = [
            'pageTitle' => 'Controller Test',
            'message' => 'Smart Tech Controller is Working!'
        ];

        $this->view('test/index', $data);
    }

    public function jsonProbe(): void
    {
        $this->json(['status' => 'ok']);
    }

    public function redirectProbe(): void
    {
        $this->redirect('/_dev/route-test');
    }
}

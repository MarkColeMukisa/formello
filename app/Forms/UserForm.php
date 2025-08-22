<?php

namespace App\Forms;

use Metalogico\Formello\Formello;

class UserForm extends Formello
{
    protected function create(): array
    {
        return [
            'method' => 'POST',
            'action' => route('users.store'),
        ];
    }

    protected function edit(): array
    {
        return [
            'method' => 'PATCH',
            'action' => route('users.update', $this->model->id),
        ];
    }    

    protected function fields(): array
    {
        return [
            'name' => [
                'label' => __('Name'),
            ],
            'email' => [
                'label' => __('Email'),
            ],
            'password' => [
                'label' => __('Password'),
            ],

        ];
    }
}
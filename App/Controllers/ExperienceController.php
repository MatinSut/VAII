<?php

namespace App\Controllers;

use App\Models\Experience;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class ExperienceController extends BaseController
{
    public function index(Request $request): Response
    {
        return $this->redirect($this->url('home.adoption'));
    }

    public function create(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $experience = new Experience();
        $experience->setFromRequest($request);
        $experience->save();
        return $this->redirect($this->url('home.adoption'));
    }

    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $experience = Experience::getOne((int)$request->value('id'));
        if ($experience === null) {
            throw new HttpException(404);
        }

        $experience->delete();
        return $this->redirect($this->url('home.adoption'));
    }
}

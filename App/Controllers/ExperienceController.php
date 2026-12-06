<?php

namespace App\Controllers;

use App\Models\Experience;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use App\Models\Cat;

class ExperienceController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        if ($action === 'create') {
            return $this->user->hasRole('user', 'admin');
        }
        if ($action === 'delete') {
            return $this->user->hasRole('admin');
        }
        return true;
    }

    public function index(Request $request): Response
    {
        return $this->redirect($this->url('home.adoption'));
    }

    public function create(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $catId = filter_var($request->value('catId'), FILTER_VALIDATE_INT);
        $comment = trim((string)$request->value('comment'));
        if ($catId === false || $catId < 1 || $comment === '' || mb_strlen($comment) > 1000) {
            throw new HttpException(400);
        }
        if (Cat::getOne($catId) === null) {
            throw new HttpException(404);
        }

        $experience = new Experience();
        $experience->catId = $catId;
        $experience->comment = $comment;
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

<?php

namespace App\Controllers;

use App\Models\Cat;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class CatController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return $this->user->hasRole('admin');
    }

    public function index(Request $request): Response
    {
        return $this->html(['cats' => Cat::getAll(null, [], '`id` ASC')]);
    }

    public function create(Request $request): Response
    {
        $cat = new Cat();
        if ($request->isPost()) {
            $error = $this->setCatFromRequest($cat, $request);
            if ($error !== null) {
                return $this->html([
                    'cat' => $cat,
                    'error' => $error,
                ], 'add');
            }

            $cat->save();
            return $this->redirect($this->url('cat.index'));
        }

        return $this->html(['cat' => $cat], 'add');
    }

    public function edit(Request $request): Response
    {
        $cat = Cat::getOne($this->getCatId($request));
        if ($cat === null) {
            throw new HttpException(404);
        }

        if ($request->isPost()) {
            $error = $this->setCatFromRequest($cat, $request);
            if ($error !== null) {
                return $this->html([
                    'cat' => $cat,
                    'error' => $error,
                ], 'form');
            }

            $cat->save();
            return $this->redirect($this->url('cat.index'));
        }

        return $this->html(['cat' => $cat], 'form');
    }

    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $cat = Cat::getOne($this->getCatId($request));
        if ($cat === null) {
            throw new HttpException(404);
        }

        $cat->delete();
        return $this->redirect($this->url('cat.index'));
    }

    private function getCatId(Request $request): int
    {
        $id = $request->value('id');
        if (!is_string($id) && !is_int($id)) {
            throw new HttpException(404);
        }

        $validatedId = filter_var($id, FILTER_VALIDATE_INT);
        if ($validatedId === false || $validatedId < 1) {
            throw new HttpException(404);
        }

        return $validatedId;
    }

    private function setCatFromRequest(Cat $cat, Request $request): ?string
    {
        $age = $request->value('age');
        $ageUnit = $request->value('ageUnit');
        $cat->setFromRequest($request, ['name', 'personality', 'description', 'adoptionStatus']);
        $cat->age = is_string($age) ? $age : null;
        $cat->ageUnit = is_string($ageUnit) ? $ageUnit : null;

        if (!is_string($age) || !ctype_digit($age) || !in_array($ageUnit, ['mesiace', 'roky'], true)) {
            return 'Vek musí byť celé nezáporné číslo.';
        }

        $age = ltrim($age, '0');
        $age = $age === '' ? '0' : $age;
        $validatedAge = filter_var($age, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 0, 'max_range' => 2147483647],
        ]);
        if ($validatedAge === false) {
            return 'Vek musí byť celé nezáporné číslo.';
        }

        $cat->age = (string)$validatedAge;

        $image = $request->file('image');
        if ($image === null || $image->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if (!$image->isOk()) {
            return 'Obrázok sa nepodarilo nahrať.';
        }
        if ($image->getSize() > 5 * 1024 * 1024) {
            return 'Obrázok môže mať najviac 5 MB.';
        }

        $mimeType = (new \finfo(FILEINFO_MIME_TYPE))->file($image->getFileTempPath());
        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        if (!is_string($mimeType) || !isset($extensions[$mimeType])) {
            return 'Vyberte obrázok vo formáte JPG, PNG alebo WebP.';
        }

        $directory = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR
            . 'uploads' . DIRECTORY_SEPARATOR . 'cats';
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            return 'Priečinok na obrázky sa nepodarilo vytvoriť.';
        }

        $fileName = bin2hex(random_bytes(16)) . '.' . $extensions[$mimeType];
        if (!$image->store($directory . DIRECTORY_SEPARATOR . $fileName)) {
            return 'Obrázok sa nepodarilo uložiť.';
        }

        $cat->image = 'uploads/cats/' . $fileName;
        return null;
    }
}

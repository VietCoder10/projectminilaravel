<?php

namespace App\Domain\Auth\Domain\Repository;

/**
 * Sử dụng các thư viện cần thiết
 */
use App\Domain\Auth\Domain\Entity\StudentEntity;
use App\Models\StudentModel;
use App\Http\Requests\StudentRequest;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use PhpParser\Node\Expr\FuncCall;

interface StudentInterface{
    public function get(Request $request): LengthAwarePaginator;
    public function show(string $id): ?StudentModel;
    public function store(StudentRequest $request): StudentModel;
    public function update(StudentRequest $request, string $id): ?StudentModel;
    public function destroy(string $id): bool;

}
<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\CompleteTaskRequest;
use App\Models\Task;
use GuzzleHttp\Psr7\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompleteTaskController extends Controller
{
    public function __invoke(CompleteTaskRequest $request, Task $task): JsonResource
    {
        $task->is_completed = $request->validated()['is_completed'];
        $task->save();

        return $task->toResource();
    }
}

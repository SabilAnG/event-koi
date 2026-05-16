<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContestantRequest;
use App\Http\Resources\ContestantResource;
use App\Models\Contestant;
use Illuminate\Http\Request;

class ContestantController extends Controller
{
    public function index(Request $request)
    {
        return ContestantResource::collection($request->user()->contestants()->latest()->paginate(15));
    }

    public function store(StoreContestantRequest $request)
    {
        $contestant = Contestant::create(['user_id' => $request->user()->id, ...$request->validated()]);
        return new ContestantResource($contestant);
    }

    public function show(Contestant $contestant)
    {
        $this->authorize('view', $contestant);
        return new ContestantResource($contestant->load('photos', 'documents', 'histories'));
    }

    public function update(StoreContestantRequest $request, Contestant $contestant)
    {
        $this->authorize('update', $contestant);
        $contestant->update($request->validated());
        return new ContestantResource($contestant);
    }

    public function destroy(Contestant $contestant)
    {
        $this->authorize('delete', $contestant);
        $contestant->delete();
        return response()->noContent();
    }
}

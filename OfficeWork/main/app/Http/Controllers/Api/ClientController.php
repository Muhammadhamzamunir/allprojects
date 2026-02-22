<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Client\StoreClientRequest;
use App\Http\Requests\Api\Client\UpdateClientRequest;
use App\Http\Resources\Api\ClientResource;
use App\Http\Resources\Api\UserTablePreferenceResource;
use App\Http\Services\Api\ClientService;
use App\Http\Services\Api\UserTablePreferenceService;
use App\Models\Api\Client;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data = $request->validate([
            'query' => 'nullable|string',
            'type' => 'string',
            'count' => 'nullable|integer',
            'date_range' => 'nullable|string',
            'filters' => 'nullable|string',
            'paginate_type' => 'nullable|string',
        ]);
        $clients = ClientService::get($data);
        $preferences =  UserTablePreferenceService::get('customers');
        return ClientResource::collection($clients)->additional([
            'preferences' => is_null($preferences) ? [] : UserTablePreferenceResource::make($preferences),
        ]);
    }

    public function getBusinesses(Request $request){
        $data = $request->validate([
            'query' => 'nullable|string'
        ]);
        $clientBusinesses = ClientService::getBusinesses($data);
        return response()->json($clientBusinesses);
    }

    /**
     * @param StoreClientRequest $request
     * @return ClientResource
     */
    public function store(StoreClientRequest $request)
    {
        $client = ClientService::create($request->validated());
        return ClientResource::make($client);
    }

    /**
     * @param Client $client
     * @return ClientResource
     */
    public function show(Client $client)
    {
        return ClientResource::make($client);
    }

    /**
     * @param UpdateClientRequest $request
     * @param Client $client
     * @return ClientResource
     */
    public function update(UpdateClientRequest $request, Client $client)
    {
        $client = ClientService::update($request->validated(), $client);
        return ClientResource::make($client);
    }

    /**
     * @param Client $client
     * @return JsonResponse
     */
    public function destroy(Client $client)
    {
        $client->delete();
         return response()->json(['message' => 'Client deleted successfully']);
    }
}

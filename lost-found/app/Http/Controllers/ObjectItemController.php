<?php

namespace App\Http\Controllers;

use App\Models\ObjectItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ObjectItemController extends Controller
{
    // Afficher tous les objets (Admin) ou uniquement les siens (User)
    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            $objects = ObjectItem::all();
        } else {
            $objects = $user->objectItems;
        }
        return response()->json($objects);
    }

    // Créer un nouvel objet
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'type' => 'required|in:lost,found',
            'location' => 'required|string',
            'date' => 'required|date',
        ]);

        $object = ObjectItem::create([
            'title' => $request->title,
            'description' => $request->description,
            'type' => $request->type,
            'location' => $request->location,
            'date' => $request->date,
            'status' => 'active',
            'user_id' => Auth::id(),
        ]);

        return response()->json($object, 201);
    }

    // Modifier un objet (Admin ou propriétaire)
    public function update(Request $request, ObjectItem $objectItem)
    {
        $user = Auth::user();
        if ($user->role !== 'admin' && $objectItem->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'title' => 'sometimes|required|string',
            'description' => 'nullable|string',
            'type' => 'sometimes|required|in:lost,found',
            'location' => 'sometimes|required|string',
            'date' => 'sometimes|required|date',
            'status' => 'sometimes|required|in:active,resolved',
        ]);

        $objectItem->update($request->all());

        return response()->json($objectItem);
    }

    // Supprimer un objet (Admin ou propriétaire)
    public function destroy(ObjectItem $objectItem)
    {
        $user = Auth::user();
        if ($user->role !== 'admin' && $objectItem->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $objectItem->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}

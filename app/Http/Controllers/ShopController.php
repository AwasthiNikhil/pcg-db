<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\User;
use App\Models\UserItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShopController extends Controller
{
    // Buy one of an item: coins and inventory change together or not at all.
    public function buy(Request $request)
    {
        $data = $request->validate(['item_id' => 'required|integer|exists:items,id']);

        return DB::transaction(function () use ($request, $data) {
            $user = User::whereKey($request->user()->id)->lockForUpdate()->first();
            $item = Item::findOrFail($data['item_id']);
            $owned = UserItem::where('user_id', $user->id)->where('item_id', $item->id)->first();

            if ($item->type === 'skin' && $owned) {
                return response()->json(['message' => 'You already own this skin.'], 422);
            }
            if ($user->coins < $item->price) {
                return response()->json(['message' => 'Not enough coins.'], 422);
            }

            $user->decrement('coins', $item->price);
            if ($owned) {
                $owned->increment('quantity');
            } else {
                UserItem::create(['user_id' => $user->id, 'item_id' => $item->id, 'quantity' => 1]);
            }

            return response()->json([
                'message' => 'Purchased.',
                'coins' => $user->coins,
                'inventory' => UserItem::with('item')->where('user_id', $user->id)->get(),
            ]);
        });
    }

    // Characters are free: switch any time. Stored as the avatar name.
    public function character(Request $request)
    {
        $data = $request->validate(['character' => 'required|in:rookie,warrior,mage,archer']);
        $user = $request->user();
        $user->avatar = $data['character'] === 'rookie' ? 'avatar' : $data['character'];
        $user->save();

        return response()->json(['message' => 'Character updated.', 'avatar' => $user->avatar]);
    }

    // Equip an owned skin, or pass null to go back to the default look.
    public function equipSkin(Request $request)
    {
        $data = $request->validate(['item_id' => 'nullable|integer']);
        $user = $request->user();

        if ($data['item_id'] ?? null) {
            $owns = UserItem::where('user_id', $user->id)->where('item_id', $data['item_id'])
                ->whereHas('item', fn ($q) => $q->where('type', 'skin'))->exists();
            if (!$owns) {
                return response()->json(['message' => 'You don’t own that skin.'], 422);
            }
        }

        $user->skin_item_id = $data['item_id'] ?? null;
        $user->save();

        return response()->json(['message' => 'Skin updated.', 'skin_item_id' => $user->skin_item_id]);
    }
}

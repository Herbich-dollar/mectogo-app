<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MatchController extends Controller
{
    /**
     * Affiche les profils à découvrir (sauf soi-même et ceux déjà likés)
     */
    public function index()
    {
        $me = Auth::user();
        
        // On récupère les IDs déjà likés (le cast 'array' dans le modèle User s'en occupe)
        $myLikes = $me->likes ?? [];

        // On cherche les utilisateurs qui ne sont pas moi et que je n'ai pas encore likés
        $users = User::where('id', '!=', $me->id)
                    ->whereNotIn('id', $myLikes)
                    ->get();

        return view('discover', compact('users'));
    }

    /**
     * Action de liker un profil
     */
    public function like($id)
    {
        $me = Auth::user();
        $target = User::findOrFail($id);

        $myLikes = $me->likes ?? [];

        if (!in_array($id, $myLikes)) {
            $myLikes[] = (int)$id;
            $me->likes = $myLikes;
            $me->save();
        }

        // Vérifier si la cible m'a déjà liké (Match réciproque)
        $targetLikes = $target->likes ?? [];
        if (in_array($me->id, $targetLikes)) {
            return back()->with('match', "Félicitations ! C'est un match avec {$target->name} !");
        }

        return back();
    }

    /**
     * Affiche la liste des matchs réciproques
     */
    public function matches()
    {
        $me = Auth::user();
        
        // On récupère les utilisateurs que j'ai likés
        $myLikes = $me->likes ?? [];
        
        // Un match = (Il est dans ma liste de likes) ET (Je suis dans sa liste de likes)
        $matches = User::whereIn('id', $myLikes)
                    ->whereJsonContains('likes', $me->id)
                    ->get();

        return view('matches', compact('matches'));
    }

    public function dashboard()
{
    $me = Auth::user();
    
    // 1. Les gens qui m'ont liké MAIS que je n'ai pas encore liké (Demandes en attente)
    $whoLikedMe = User::whereJsonContains('likes', $me->id)
                    ->where('id', '!=', $me->id)
                    ->get()
                    ->filter(function($user) use ($me) {
                        $myLikes = $me->likes ?? [];
                        return !in_array($user->id, $myLikes);
                    });

    // 2. Statistiques rapides
    $totalMatches = User::whereIn('id', $me->likes ?? [])
                    ->whereJsonContains('likes', $me->id)
                    ->count();

    return view('dashboard', compact('whoLikedMe', 'totalMatches'));
}
}
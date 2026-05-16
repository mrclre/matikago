<?php
namespace App\Services;

use App\Models\Quest;
use App\Models\QuestSiswa;
use App\Models\GameProgress;
use App\Models\Game;
use App\Models\SubMateriProgress;

class QuestService
{
    /**
     * @param $user
     * @param string   $type     quest_type
     * @param int      $value    berapa yang ditambah (default 1)
     * @param int|null $refId    level_id (fruit_basket.id / pizza_level.id) atau sub_materi_id
     * @param string|null $refType  'fruit_basket' | 'pizza_level' | null
     */
    public static function check(
        $user,
        string $type,
        int $value = 1,
        ?int $refId = null,
        ?string $refType = null
    ): void {
        $quests = Quest::where('quest_type', $type)
            ->where('status', 'aktif')
            ->get();

        foreach ($quests as $quest) {
            // Kalau quest punya target_ref, refId harus cocok
            if ($quest->target_ref !== null) {
                if ($quest->target_ref !== $refId) continue;

                // Kalau quest juga set target_ref_type, harus cocok juga
                if ($quest->target_ref_type !== null && $quest->target_ref_type !== $refType) {
                    continue;
                }
            }

            $progress = QuestSiswa::firstOrCreate(
                ['user_id' => $user->id, 'quest_id' => $quest->id],
                ['progress' => 0, 'status' => 'pending', 'is_claimed' => false]
            );

            if ($progress->status === 'selesai') continue;

            if ($type === 'total_fragment') {
                $progress->progress = $value;
            } else {
                $progress->progress += $value;
            }

            if ($progress->progress >= $quest->target) {
                $progress->progress = $quest->target;
                $progress->status   = 'selesai';
                $progress->save();

                if ($type !== 'complete_quest') {
                    self::check($user, 'complete_quest');
                }
                continue;
            }

            $progress->save();
        }
    }

    public static function syncExistingProgress($user): void
    {
        $quests = Quest::where('status', 'aktif')->get();

        foreach ($quests as $quest) {
            $progress = QuestSiswa::firstOrCreate(
                ['user_id' => $user->id, 'quest_id' => $quest->id],
                ['progress' => 0, 'status' => 'pending', 'is_claimed' => false]
            );

            if ($progress->status === 'selesai') continue;

            $currentProgress = 0;

            switch ($quest->quest_type) {

                case 'total_fragment':
                    $currentProgress = $user->koin_user ?? 0;
                    break;

                case 'complete_quest':
                    $currentProgress = QuestSiswa::where('user_id', $user->id)
                        ->where('status', 'selesai')
                        ->count();
                    break;

                case 'complete_submateri':
                    $query = SubMateriProgress::where('user_id', $user->id)
                        ->where('is_read', true);
                    if ($quest->target_ref) {
                        $query->where('sub_materi_id', $quest->target_ref);
                    }
                    $currentProgress = $query->count();
                    break;

                case 'finish_game':
                    $query = GameProgress::where('user_id', $user->id)
                        ->where('is_completed', true);
                    if ($quest->target_ref && $quest->target_ref_type) {
                        // Quest spesifik ke 1 level → cukup cek exists
                        $currentProgress = $query
                            ->where('level_id',   $quest->target_ref)
                            ->where('level_type', $quest->target_ref_type)
                            ->count();
                    } else {
                        // Quest umum → hitung distinct game
                        $currentProgress = $query->distinct('game_id')->count('game_id');
                    }
                    break;

                case 'play_game':
                    $query = GameProgress::where('user_id', $user->id);
                    if ($quest->target_ref && $quest->target_ref_type) {
                        $currentProgress = $query
                            ->where('level_id',   $quest->target_ref)
                            ->where('level_type', $quest->target_ref_type)
                            ->count();
                    } else {
                        $currentProgress = $query->distinct('game_id')->count('game_id');
                    }
                    break;

                // streak & correct_answer tidak bisa di-sync dari history
                case 'streak':
                case 'correct_answer':
                    continue 2;
            }

            $progress->progress = $currentProgress;
            if ($currentProgress >= $quest->target) {
                $progress->progress = $quest->target;
                $progress->status   = 'selesai';
            }
            $progress->save();
        }
    }
}
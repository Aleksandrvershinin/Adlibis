<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\News;
use App\Models\VideoPost;
use App\Models\Comment;

class CommentSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $newsPosts = News::all();
        $videoPosts = VideoPost::all();

        // Создаем комментарии к новостям
        foreach ($newsPosts as $news) {
            for ($i = 1; $i <= 10; $i++) {
                $user = $users->random();
                $comment = $news->comments()->create([
                    'user_id' => $user->id,
                    'body' => "Комментарий #$i к новости {$news->id} от {$user->name}",
                ]);

                // Создаем ответы на комментарий
                for ($j = 1; $j <= 2; $j++) {
                    $replyUser = $users->random();
                    $comment->comments()->create([
                        'user_id' => $replyUser->id,
                        'body' => "Ответ #$j на комментарий #$i к новости {$news->id} от {$replyUser->name}",
                    ]);
                }
            }
        }

        // Создаем комментарии к видео
        foreach ($videoPosts as $video) {
            for ($i = 1; $i <= 10; $i++) {
                $user = $users->random();
                $comment = $video->comments()->create([
                    'user_id' => $user->id,
                    'body' => "Комментарий #$i к видео {$video->id} от {$user->name}",
                ]);

                // Ответы на комментарий
                for ($j = 1; $j <= 2; $j++) {
                    $replyUser = $users->random();
                    $comment->comments()->create([
                        'user_id' => $replyUser->id,
                        'body' => "Ответ #$j на комментарий #$i к видео {$video->id} от {$replyUser->name}",
                    ]);
                }
            }
        }
    }
}

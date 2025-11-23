<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JeuxSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('jeux')->insert([
            [
                'id' => 1,
                'genre_id' => 1,
                'created_by' => 1,
                'nom' => 'Counter-Strike 2',
                'developpeur' => 'Valve',
                'photo' => 'Counter_Strike_2.jpg',
                'showPhoto1' => 'Counter_Strike_2_2.jpg',
                'showPhoto2' => 'Counter_Strike_2_3.jpg',
                'showPhoto3' => 'Counter_Strike_2_4.jpg',
                'showVideo' => 'Counter_Strike_2_5.webm',
                'description' => 'Counter-Strike 2 is a 2023 free-to-play tactical first-person shooter game developed 
                    and published by Valve. It is the fifth entry in the Counter-Strike series, developed as an updated 
                    version of the previous entry, Counter-Strike: Global Offensive (2012). The game was announced on 
                    March 22, 2023, and was released on September 27, 2023, for Windows and Linux, replacing Global Offensive on Steam.',
                'joueursSimultaneParM' => 1.8,
                'rating' => 9,
                'size' => 60,
                'dateDeSortie' => '2023-09-27',
                'created_at' => now()
            ],
            [
                'id' => 2,
                'genre_id' => 14,
                'created_by' => 1,
                'nom' => 'Dota 2',
                'developpeur' => 'Valve',
                'photo' => 'Dota_2.jpg',
                'showPhoto1' => 'Dota_2_2.jpg',
                'showPhoto2' => 'Dota_2_3.jpg',
                'showPhoto3' => 'Dota_2_4.jpg',
                'showVideo' => 'Dota_2_5.webm',
                'description' => 'Dota 2 is a 2013 multiplayer online battle arena (MOBA) video game by Valve. The game is a sequel 
                    to Defense of the Ancients (DotA), a community-created mod for Blizzard Entertainment\'s Warcraft III: Reign of Chaos. 
                    Dota 2 is played in matches between two teams of five players, with each team occupying and defending their own separate 
                    base on the map. Each of the ten players independently controls a character known as a hero that has unique abilities 
                    and differing styles of play.',
                'joueursSimultaneParM' => 1.3,
                'rating' => 9,
                'size' => 60,
                'dateDeSortie' => '2013-07-09',
                'created_at' => now()
            ],
            [
                'id' => 3,
                'genre_id' => 4,
                'created_by' => 1,
                'nom' => 'PUBG BATTLEGROUNDS',
                'developpeur' => 'PUBG Corporation',
                'photo' => 'PUBG_BATTLEGROUNDS.jpg',
                'showPhoto1' => 'PUBG_BATTLEGROUNDS_2.jpg',
                'showPhoto2' => 'PUBG_BATTLEGROUNDS_3.jpg',
                'showPhoto3' => 'PUBG_BATTLEGROUNDS_4.jpg',
                'showVideo' => 'PUBG_BATTLEGROUNDS_5.mp4',
                'description' => 'PUBG: Battlegrounds (previously known as PlayerUnknown\'s Battlegrounds) is a 2017 battle royale video 
                    game published by Krafton, and developed by Krafton\'s PUBG Studios. The game, which was inspired by the Japanese film 
                    Battle Royale (2000), is based on previous mods created by Brendan "PlayerUnknown" Greene for other games, and expanded 
                    into a standalone game under Greene\'s creative direction.',
                'joueursSimultaneParM' => 3.3,
                'rating' => 6,
                'size' => 40,
                'dateDeSortie' => '2017-03-23',
                'created_at' => now()
            ],
            [
                'id' => 4,
                'genre_id' => 4,
                'created_by' => 1,
                'nom' => 'Apex Legends',
                'developpeur' => 'Respawn',
                'photo' => 'Apex_Legends.jpg',
                'showPhoto1' => 'Apex_Legends_2.jpg',
                'showPhoto2' => 'Apex_Legends_3.jpg',
                'showPhoto3' => 'Apex_Legends_4.jpg',
                'showVideo' => 'Apex_Legends_5.webm',
                'description' => 'Apex Legends is a 2019 battle royale-hero shooter video game developed by Respawn Entertainment 
                    and published by Electronic Arts, set in the same science fiction universe as Respawn\'s Titanfall series. It 
                    is offered free-to-play and is continuously updated under the games as a service model; the game was originally 
                    released for PlayStation 4, Windows, and Xbox One in February 2019 and was followed by versions for Nintendo Switch 
                    in 2021 and both PlayStation 5 and Xbox Series X/S in 2022, with all supporting cross-platform multiplayer. A mobile 
                    version designed for touchscreens was briefly available until its discontinuation in 2023.',
                'joueursSimultaneParM' => 0.6,
                'rating' => 6,
                'size' => 75,
                'dateDeSortie' => '2019-02-04',
                'created_at' => now()
            ],
            [
                'id' => 5,
                'genre_id' => 13,
                'created_by' => 1,
                'nom' => 'Rust',
                'developpeur' => 'Facepunch Studios',
                'photo' => 'Rust.jpg',
                'showPhoto1' => 'Rust_2.jpg',
                'showPhoto2' => 'Rust_3.jpg',
                'showPhoto3' => 'Rust_4.jpg',
                'showVideo' => 'Rust_5.mp4',
                'description' => 'Rust is a multiplayer survival video game developed by Facepunch Studios. It was first released in 
                    early access in December 2013 and received its full release in February 2018. Rust is available on Windows and macOS. Console 
                    versions for PlayStation 4 and Xbox One developed in conjunction with Double Eleven were released in May 2021. Rust was 
                    initially created as a clone of DayZ, a popular mod for ARMA 2, with crafting elements akin to those in Minecraft.',
                'joueursSimultaneParM' => 0.2,
                'rating' => 9,
                'size' => 25,
                'dateDeSortie' => '2013-12-11',
                'created_at' => now()
            ],
            [
                'id' => 6,
                'genre_id' => 10,
                'created_by' => 1,
                'nom' => 'Stardew Valley',
                'developpeur' => 'ConcernedApe',
                'photo' => 'Stardew_Valley.jpg',
                'showPhoto1' => 'Stardew_Valley_2.jpg',
                'showPhoto2' => 'Stardew_Valley_3.jpg',
                'showPhoto3' => 'Stardew_Valley_4.jpg',
                'showVideo' => 'Stardew_Valley_5.mp4',
                'description' => 'Stardew Valley is a 2016 farm life simulation role-playing video game developed by Eric "ConcernedApe" 
                    Barone. Players take the role of a character who inherits their deceased grandfather\'s dilapidated farm in a place known 
                    as "Stardew Valley". The game was originally released for Windows in February 2016 before being ported to other platforms. 
                    Stardew Valley is an open-ended game, allowing players to grow crops, raise livestock, fish, cook, mine, forage, and socialize 
                    with the townspeople, including the ability to marry and have children. It allows up to eight players to play online together.',
                'joueursSimultaneParM' => 0.2,
                'rating' => 10,
                'size' => 0.5,
                'dateDeSortie' => '2016-02-26',
                'created_at' => now()
            ],
            [
                'id' => 7,
                'genre_id' => 3,
                'created_by' => 1,
                'nom' => 'Monster Hunter World',
                'developpeur' => 'CAPCOM Co., Ltd.',
                'photo' => 'Monster_Hunter_World.jpg',
                'showPhoto1' => 'Monster_Hunter_World_2.jpg',
                'showPhoto2' => 'Monster_Hunter_World_3.jpg',
                'showPhoto3' => 'Monster_Hunter_World_4.jpg',
                'showVideo' => 'Monster_Hunter_World_5.mp4',
                'description' => 'Monster Hunter: World is a 2018 action role-playing game developed and published by Capcom. The fifth 
                    mainline installment in the Monster Hunter series, it was released worldwide for PlayStation 4 and Xbox One in January 2018, 
                    with a Windows version following in August 2018. In the game, the player takes the role of a Hunter, tasked to hunt down and 
                    either kill or trap monsters that roam in one of several environmental spaces. If successful, the player is rewarded through 
                    loot consisting of parts from the monster and other elements that are used to craft weapons and armor, amongst other equipment.',
                'joueursSimultaneParM' => 0.3,
                'rating' => 9,
                'size' => 52,
                'dateDeSortie' => '2018-01-26',
                'created_at' => now()
            ],
            [
                'id' => 8,
                'genre_id' => 2,
                'created_by' => 1,
                'nom' => 'Banana',
                'developpeur' => 'Sky, AestheticSpartan, O\'Brian',
                'photo' => 'Banana.jpg',
                'showPhoto1' => 'Banana_2.jpg',
                'showPhoto2' => 'Banana_3.jpg',
                'showPhoto3' => 'Banana_4.jpg',
                'showVideo' => 'Banana_5.webm',
                'description' => 'Banana is a 2024 free-to-play clicker game released through Steam. The game consists of an image of a banana, 
                    which increments a counter whenever clicked. Released by a team of four developers in April 2024, Banana is based off of an earlier 
                    clicker game titled Egg. Like Egg, the game\'s primary purpose is to periodically grant items to players which can be bought and 
                    sold on the Steam Marketplace. Although the vast majority of the banana items only sell for a few U.S. cents, rarer bananas can 
                    sell for much higher, with the highest known sale reaching a price of US$1,378.58. The game has generated controversy, with some 
                    calling it a scam.',
                'joueursSimultaneParM' => 0.9,
                'rating' => 9,
                'size' => 2,
                'dateDeSortie' => '2024-04-23',
                'created_at' => now()
            ],
            [
                'id' => 9,
                'genre_id' => 2,
                'created_by' => 1,
                'nom' => 'NARAKA BLADEPOINT',
                'developpeur' => '24 Entertainment',
                'photo' => 'NARAKA_BLADEPOINT.jpg',
                'showPhoto1' => 'NARAKA_BLADEPOINT_2.jpg',
                'showPhoto2' => 'NARAKA_BLADEPOINT_3.jpg',
                'showPhoto3' => 'NARAKA_BLADEPOINT_4.jpg',
                'showVideo' => 'NARAKA_BLADEPOINT_5.mp4',
                'description' => 'Naraka: Bladepoint (Chinese: 永劫无间; pinyin: yǒngjiéwújiàn) is a free-to-play wuxia action battle royale game 
                    developed by 24 Entertainment and published by NetEase Games Montreal. It is a game where up to 60 players fight each other to be 
                    the last one standing. The game incorporates martial arts-inspired melee combat and features a rock-paper-scissors combat system. 
                    There are vast arsenals of melee and ranged weapons to choose from, as well as a grappling hook that can be used for both combat 
                    and traversal. In addition, each hero has unique skills and talents, allowing for customization to suit your play style',
                'joueursSimultaneParM' => 0.4,
                'rating' => 7,
                'size' => 20,
                'dateDeSortie' => '2021-08-11',
                'created_at' => now()
            ],
            [
                'id' => 10,
                'genre_id' => 10,
                'created_by' => 1,
                'nom' => 'Farming Simulator 25',
                'developpeur' => 'Giants Software',
                'photo' => 'Farming_Simulator_25.jpg',
                'showPhoto1' => 'Farming_Simulator_25_2.jpg',
                'showPhoto2' => 'Farming_Simulator_25_3.jpg',
                'showPhoto3' => 'Farming_Simulator_25_4.jpg',
                'showVideo' => 'Farming_Simulator_25_5.webm',
                'description' => 'Farming Simulator is a farming simulation video game series developed by GIANTS Software. The locations are 
                    based on American, European and Asian environments. Players are able to farm, breed livestock, grow crops, and sell assets created 
                    from farming. The games have sold over 25 million copies combined, as well as had 90 million mobile downloads. The game was 
                    originally revised, expanded, and re-released every two years, (excluding their newest two releases) with better graphics, a larger 
                    array of vehicles, and more interesting tasks for the user to perform.',
                'joueursSimultaneParM' => 0.1,
                'rating' => 7,
                'size' => 45,
                'dateDeSortie' => '2024-11-12',
                'created_at' => now()
            ]
        ]);
    }
}

<?php

namespace Database\Seeders;

use App\Models\Bunny;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class BunnySeeder extends Seeder
{
    /**
     * Seed the gallery with sample bunnies and their photos (no factory/fake(), works with --no-dev).
     */
    public function run(): void
    {
        if (Bunny::query()->exists()) {
            return;
        }

        $admin = User::query()->oldest('id')->first();
        if (! $admin) {
            return;
        }

        $samples = [
            ['Arang', 'Netherland Dwarf', '1 tahun', 'Betina', 'Kecil, hitam legam, dan paling cepat kalau dengar suara kantong wortel dibuka.', 'arang.jpg', 'Foto: SloMo2639, Public Domain, via Wikimedia Commons'],
            ['Kopi', 'Holland Lop', '2 tahun', 'Jantan', 'Telinganya turun lemas dan bulunya cokelat kopi susu. Suka rebahan menempel di kaki orang yang lagi duduk.', 'kopi.jpg', 'Foto: Orlandkurtenbach, Public Domain, via Wikimedia Commons'],
            ['Abu', 'Rex', '3 tahun', 'Jantan', 'Bulu abu-abunya selembut beludru. Kalem, tapi selalu jadi yang pertama sampai di mangkuk sayur.', 'abu.jpg', 'Foto: DestinationFearFan, CC BY-SA 4.0, via Wikimedia Commons'],
            ['Jahe', 'Lionhead', '8 bulan', 'Betina', 'Jambul oranye di kepalanya bikin dia mirip singa kecil. Hobi lompat-lompat kegirangan tiap pagi.', 'jahe.jpg', 'Foto: HutchRock, CC0, via Wikimedia Commons'],
            ['Awan', 'Dutch', '2 tahun', 'Jantan', 'Belang abu-putih yang rapi seperti pakai jas. Senang menjelajah rumput dan terowongan kardus.', 'awan.jpg', 'Foto: Sahrazad, Public Domain, via Wikimedia Commons'],
            ['Panda', 'Angora', '6 bulan', 'Betina', 'Bulu hitam-putih yang mengembang dan harus disisir tiap hari. Manja dan betah dielus lama-lama.', 'panda.jpg', 'Foto: Avro52, Public Domain, via Wikimedia Commons'],
        ];

        $disk = Storage::disk('public');

        foreach ($samples as [$name, $breed, $age, $gender, $description, $asset, $credit]) {
            $sourcePath = database_path('seeders/images/'.$asset);
            $targetPath = 'bunnies/'.$asset;

            if (File::exists($sourcePath)) {
                $disk->put($targetPath, File::get($sourcePath));
            }

            $admin->bunnies()->create([
                'name' => $name,
                'breed' => $breed,
                'age' => $age,
                'gender' => $gender,
                'description' => $description,
                'image_path' => $targetPath,
                'credit' => $credit,
            ]);
        }
    }
}

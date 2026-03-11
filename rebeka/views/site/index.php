<?php

/** @var yii\web\View $this */

$this->title = 'My Yii Application';
?>
<div class="site-index space-y-6">
    <section class="hero rounded-box bg-base-100 p-8 shadow-sm">
        <div class="hero-content w-full flex-col gap-6 text-center">
            <div class="space-y-3">
                <h1 class="text-4xl font-bold">Yii + Tailwind + DaisyUI</h1>
                <p class="mx-auto max-w-2xl text-base-content/70">
                    Integrasi frontend sudah aktif. Anda bisa tetap jalan bertahap dari tampilan lama
                    sambil membangun komponen baru yang konsisten dengan DaisyUI.
                </p>
            </div>
            <div class="join">
                <a class="btn btn-primary join-item" href="https://www.yiiframework.com" target="_blank" rel="noopener noreferrer">Get Started</a>
                <a class="btn btn-outline join-item" href="https://daisyui.com/components/" target="_blank" rel="noopener noreferrer">DaisyUI Components</a>
            </div>
        </div>
    </section>

    <section class="alert alert-info">
        <span>Tip: gunakan class DaisyUI seperti <strong>card</strong>, <strong>alert</strong>, <strong>btn</strong>, dan <strong>input</strong> untuk hasil cepat dan rapi.</span>
    </section>

    <section class="grid gap-6 lg:grid-cols-3">
        <article class="card bg-base-100 shadow-sm">
            <div class="card-body">
                <h2 class="card-title">Documentation</h2>
                <p>Panduan resmi Yii untuk konsep MVC, routing, form, dan best practice project structure.</p>
                <div class="card-actions justify-end">
                    <a class="btn btn-sm btn-primary" href="https://www.yiiframework.com/doc/" target="_blank" rel="noopener noreferrer">Open</a>
                </div>
            </div>
        </article>

        <article class="card bg-base-100 shadow-sm">
            <div class="card-body">
                <h2 class="card-title">Community Forum</h2>
                <p>Tempat diskusi issue implementasi, pattern arsitektur, dan troubleshooting Yii sehari-hari.</p>
                <div class="card-actions justify-end">
                    <a class="btn btn-sm btn-primary" href="https://www.yiiframework.com/forum/" target="_blank" rel="noopener noreferrer">Open</a>
                </div>
            </div>
        </article>

        <article class="card bg-base-100 shadow-sm">
            <div class="card-body">
                <h2 class="card-title">Extensions</h2>
                <p>Koleksi package tambahan untuk mempercepat fitur autentikasi, grid, RBAC, dan integrasi lain.</p>
                <div class="card-actions justify-end">
                    <a class="btn btn-sm btn-primary" href="https://www.yiiframework.com/extensions/" target="_blank" rel="noopener noreferrer">Open</a>
                </div>
            </div>
        </article>
    </section>

    <section class="card bg-base-100 shadow-sm">
        <div class="card-body">
            <h2 class="card-title">Sample Form Style</h2>
            <p class="text-base-content/70">Contoh gaya form dengan DaisyUI untuk dipakai sebagai acuan halaman CRUD/login berikutnya.</p>

            <form class="grid gap-4 md:grid-cols-2">
                <label class="form-control w-full">
                    <div class="label">
                        <span class="label-text">Nama Proyek</span>
                    </div>
                    <input type="text" class="input input-bordered w-full" placeholder="Contoh: Rebeka Portal" />
                </label>

                <label class="form-control w-full">
                    <div class="label">
                        <span class="label-text">Environment</span>
                    </div>
                    <select class="select select-bordered w-full">
                        <option>Development</option>
                        <option>Staging</option>
                        <option>Production</option>
                    </select>
                </label>

                <label class="form-control md:col-span-2">
                    <div class="label">
                        <span class="label-text">Keterangan</span>
                    </div>
                    <textarea class="textarea textarea-bordered h-28" placeholder="Tulis catatan singkat..."></textarea>
                </label>

                <div class="md:col-span-2 flex justify-end gap-2">
                    <button type="button" class="btn btn-ghost">Reset</button>
                    <button type="button" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </section>
</div>
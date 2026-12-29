<?php

return [
    'type' => 'game',

    /*
    |--------------------------------------------------------------------------
    | Site Data (previously Jekyll _config.yml/site.data)
    |--------------------------------------------------------------------------
    |
    | This file contains content-ish configuration used in templates
    | (logos, contact info, social links, current jam state, etc.).
    |
    | Access it using: config('jam.key'). Everything not set here comes from the
    | engine's defaults and the preset named by `type`.
    |
    */

    'website' => 'https://hagenberg-gamejam.at',
    'phone_number' => '',
    'email' => 'info@hagenberg-gamejam.at',

    'company' => [
        'name' => 'University of Applied Sciences Upper Austria – Department of Digital Media',
        'url' => 'https://fh-ooe.at/',
        'address' => 'Softwarepark 11, 4232 Hagenberg, Austria',
    ],

    // These are media file names (stored under _media/)
    'branding' => [
        'logo_dark' => 'hagenberg_game_jam_logo_black.svg',
        'logo_light' => 'hagenberg_game_jam_logo_white.svg',
    ],

    'social' => [
        'instagram' => 'https://www.instagram.com/hagenberg_gamejam/',
        'github' => 'https://github.com/Hagenberg-Jams/hagenberg-gamejam.at/',
        'discord' => 'https://discord.gg/kh2rXBj8nr',
    ],

    'latest_jam' => '2026',

    'voting' => [
        'active' => false,
        'url' => 'https://www.instagram.com/hagenberg_gamejam/',
        'deadline' => '2026-01-25T23:59:00',
    ],

    'registration' => [
        'next_jam' => '2026',
        'active' => false,
        // Empty: the form on this site at /register.
        'url' => '',
        'deadline' => '2026-12-06T23:59:00',
        'form' => [
            'enabled' => true,
            // A team lead and up to 5 members.
            'team_size' => [1, 6],
            'onsite_capacity' => 100,
            'fields' => [
                'participation' => true,
                'discord' => true,
                'programs' => true,
                'comment' => true,
            ],
            'programs_label' => 'Study programme',
            'programs' => [
                'Digital Arts Bachelor (DA.ba)',
                'Media Technology and Design (MTD.ba)',
                'Digital Arts Master (DA.ma)',
                'Interactive Media Master (IM.ma)',
                'AI-Driven Computer Science (ACS.ba)',
                'Artificial Intelligence Solutions (AIS.ba)',
                'Automotive Computing (AC.ba)',
                'Design of Digital Products (DDP.ba)',
                'Hardware-Software-Design (HSD.ba)',
                'Communication and Knowledge Media Bachelor (KWM.ba)',
                'Medical and Bioinformatics (MBI.ba)',
                'Mobile Computing Bachelor (MC.ba)',
                'Secure Information Systems Bachelor (SI.ba)',
                'Software Engineering Bachelor (SE.ba)',
                'Artificial Intelligence & Data Engineering (ADE.ma)',
                'Data Science and Engineering (DSE.ma)',
                'Digital Energy Solutions (DES.ma)',
                'Embedded Systems Design (ESD.ma)',
                'Energy Informatics (ENI.ma)',
                'Human-Centered Computing (HCC.ma)',
                'Information Engineering and Management (IEM.ma)',
                'Information Security Management (ISM.ma)',
                'Communication and Knowledge Media Master (KWM.ma)',
                'Mobile Computing Master (MC.ma)',
                'Robotics Systems Engineering (RSE.ma)',
                'Secure Information Systems Master (SI.ma)',
                'Software Engineering Master (SE.ma)',
                'Other UAP campus (Linz, Wels, Steyr)',
                'Alumni (graduates of any programme, not studying anymore)',
                'External (not studying at UAP)',
            ],
            'nickname_label' => 'Nickname',
            // Organisers are in the GitHub secret JAM_REGISTRATION_NOTIFY.
            'from' => 'noreply@hagenberg-gamejam.at',
            'retention_days' => 90,
            'turnstile_site_key' => '0x4AAAAAAF1-azvKHw7ApI_n',
            'access' => [
                'team' => 'hagenberg-jams',
                'aud' => '3e38e837a89d35c05f4e48869cc8c12a5987782edb18dfbed257cebe9b642337',
            ],
            'texts' => [
                'intro' => 'Register your team for the Hagenberg Game Jam 2026! A team consists of a team lead and up to 5 members. We can host up to 100 people on site, and remote participation via Discord is possible too.',
                'confirmed' => 'Join our Discord to get the latest news and your team roles: https://discord.gg/kh2rXBj8nr',
                'declined' => '',
            ],
        ],
    ],

    // Upload page at /submit for the end of the jam, admin page at /admin/submissions.
    // Teams are the confirmed registrations, the upload code is the GitHub secret JAM_SUBMISSION_CODE.
    // Turnstile, sender, organisers and Access come from the registration form above.
    'submission' => [
        'enabled' => true,
        // Empty: the end of the jam. Later uploads are marked as late.
        'deadline' => '',
        // Above the categories from _data/jams/YYYY.yaml on the upload page.
        'texts' => [
            'category_label' => 'How much AI did you use?',
            'category_hint' => 'The awards are given in each category, so choose honestly. You can change it with a later upload.',
        ],
    ],

    // Confirmed teams on site choose their room at /rooms until the start of the jam, organisers manage it at /admin/rooms.
    // The list only fills an empty year: afterwards, rooms are added and changed on the admin page.
    'rooms' => [
        'enabled' => true,
        'max_teams' => 4,
        'list' => [
            ['name' => 'GST', 'features' => 'Computers, graphic tablets', 'seats' => 25],
            ['name' => 'UST', 'features' => 'Computers, graphic tablets', 'seats' => 25],
            ['name' => 'WHS', 'features' => 'Computers', 'seats' => 24],
            ['name' => 'SUB', 'features' => 'Computers', 'seats' => 24],
            ['name' => 'FRG', 'features' => 'Computers (Mac)', 'seats' => 24],
            ['name' => 'SR1.SAIL', 'features' => 'No computers', 'seats' => 24],
            ['name' => 'GDS', 'features' => 'Computers', 'seats' => 10, 'max_teams' => 2],
            ['name' => 'DMS', 'features' => 'Computers', 'seats' => 6, 'max_teams' => 1],
        ],
        'texts' => [
            'intro' => 'Please choose a room for your team. This way, everyone knows where to set up on Saturday morning.',
        ],
    ],

    // Teams request a private GitHub repository at /repo until the end of the jam, organisers correct requests at /admin/repos.
    // The shared code is the GitHub secret JAM_REPO_CODE, the token for the organisation the secret JAM_GITHUB_TOKEN.
    'repos' => [
        'enabled' => true,
        'org' => 'Hagenberg-Game-Jam-2026',
        'name' => '{team}',
        'max_users' => 10,
        // Unity, Unreal Engine and Godot come from the engine. Everything else, such as GameMaker or Construct, takes the general template.
        'engines' => [
            'other' => ['label' => 'Other engine or tool', 'template' => 'template-other'],
        ],
        'texts' => [
            'intro' => "Want to work on a shared codebase? Request a private GitHub repository for your team. It comes set up for "
                . "your engine: `.gitignore`, `.gitattributes` with Git LFS for large files, and a README with tips for working together. "
                . "All repositories share one Git LFS quota, so please keep builds and source art out of Git.\n\n"
                . "You don't need a repository from us: any other version control is fine too.",
        ],
    ],

    // The Discord server, for jam:discord-setup, jam:discord-roles and jam:discord-archive.
    // Members of a team get "Game Jam Alum" when its channels are archived, and the team roles stand above it.
    'discord' => [
        'alumni_role' => 'Game Jam Alum',
    ],

    'labels' => [
        // The categories of a jam, on the year and project pages.
        'category' => 'AI usage',
    ],

    /*
    |--------------------------------------------------------------------------
    | Game download base URL (e.g. Cloudflare R2 public bucket)
    |--------------------------------------------------------------------------
    |
    | When set, download links point to {base}/games/{year}/{file} instead of
    | /games/{year}/{file}. Use for production when games are served from R2.
    | Leave empty for local or same-origin /games/.
    |
    */
    'downloads' => [
        'base_url' => env('GAMES_BASE_URL', null),
    ],
];

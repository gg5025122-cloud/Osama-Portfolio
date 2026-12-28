<?php

return [

    'dashboard' => [

        [
            'group' => 'Overview',
            'label' => 'Dashboard',
            'icon' => 'layout-dashboard',
            'route' => 'dashboard.index',
            'active' => 'dashboard.index',
        ],

        [
            'group' => 'Portfolio',
            'label' => 'Profile',
            'icon' => 'user-round',
            'route' => 'dashboard.profile.edit',
            'active' => 'dashboard.profile.*',
        ],

        [
            'group' => 'Portfolio',
            'label' => 'Projects',
            'icon' => 'folder-kanban',
            'route' => 'dashboard.projects.index',
            'active' => 'dashboard.projects.*',
        ],

        [
            'group' => 'Portfolio',
            'label' => 'Categories',
            'icon' => 'layers',
            'route' => 'dashboard.categories.index',
            'active' => 'dashboard.categories.*',
        ],

        [
            'group' => 'Portfolio',
            'label' => 'Skills',
            'icon' => 'code-xml',
            'route' => 'dashboard.skills.index',
            'active' => 'dashboard.skills.*',
        ],

        [
            'group' => 'Portfolio',
            'label' => 'Technologies',
            'icon' => 'cpu',
            'route' => 'dashboard.technologies.index',
            'active' => 'dashboard.technologies.*',
        ],

        [
            'group' => 'Career',
            'label' => 'Experiences',
            'icon' => 'briefcase-business',
            'route' => 'dashboard.experiences.index',
            'active' => 'dashboard.experiences.*',
        ],

        [
            'group' => 'Career',
            'label' => 'Education',
            'icon' => 'graduation-cap',
            'route' => 'dashboard.educations.index',
            'active' => 'dashboard.educations.*',
        ],

        [
            'group' => 'Career',
            'label' => 'Certificates',
            'icon' => 'award',
            'route' => 'dashboard.certificates.index',
            'active' => 'dashboard.certificates.*',
        ],

        [
            'group' => 'Communication',
            'label' => 'Social Links',
            'icon' => 'link',
            'route' => 'dashboard.social-links.index',
            'active' => 'dashboard.social-links.*',
        ],

        [
            'group' => 'Communication',
            'label' => 'Messages',
            'icon' => 'mail',
            'route' => 'dashboard.messages.index',
            'active' => 'dashboard.messages.*',
        ],

        [
            'group' => 'System',
            'label' => 'Settings',
            'icon' => 'settings',
            'route' => 'dashboard.settings.index',
            'active' => 'dashboard.settings.*',
        ],

    ],

];

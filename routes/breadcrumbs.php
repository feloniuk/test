<?php

// Home
Breadcrumbs::for('all-policies', function ($trail) {
    $trail->push('all-policies', route('site.page', 'all-policies'));
});
//2-level
// Sellers Rules
Breadcrumbs::for('Sellers Rules_all', function ($trail) {
    $trail->parent('all-policies');
    $trail->push('Sellers policies',route('policy.site.sellers' ));
});

// Buyers Policies
Breadcrumbs::for('Buyers Policies_all', function ($trail) {
    $trail->parent('all-policies');
    $trail->push('Buyers Policies', route('policy.site.buyers'));
});

// Third Parties
Breadcrumbs::for('Third Parties_all', function ($trail) {
    $trail->parent('all-policies');
    $trail->push('Third Parties ', route('policy.site.all'));
});


//3-level
Breadcrumbs::for('Third Parties', function ($trail, $policy) {
    $trail->parent('Third Parties_all');
    $trail->push($policy->title, route('policy.site.show', $policy->title ));
});




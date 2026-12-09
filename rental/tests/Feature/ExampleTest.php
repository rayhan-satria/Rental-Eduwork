<?php

it('redirects the home page to the catalog', function () {
    $response = $this->get('/');

    $response->assertRedirect('/katalog');
});

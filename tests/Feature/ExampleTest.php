<?php
use Illuminate\Foundation\Testing\RefreshDatabase;
 
pest()->use(RefreshDatabase::class);
test('the application returns a successful response', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});


// test('the home page contain links', function () {
//     $response = $this->get('/');

//     $response->assertViewHas("Shorten your links");
// });



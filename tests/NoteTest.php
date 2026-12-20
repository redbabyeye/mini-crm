<?php

require_once __DIR__.'/ApiCase.php';
final class NoteTest extends ApiCase
{
    public function test_card_shows_latest_note_first_with_its_author(): void
    {
        $id = $this->api('POST', 'clients', $this->client())->getData()->id;
        $path = "clients/$id/notes";
        $this->assertSame(422, $this->api('POST', $path, ['body' => ' '])->getStatusCode());
        $this->assertSame(201, $this->api('POST', $path, ['body' => 'Смета до пятницы'])->getStatusCode());
        $this->api('POST', $path, ['body' => 'Согласовано'], 'ivan');
        $notes = $this->api('GET', "clients/$id")->getData()->notes;
        $this->assertSame(['ivan', 'anna'], array_column($notes, 'author'));
        $this->assertSame(['Согласовано', 'Смета до пятницы'], array_column($notes, 'body'));
        $this->assertNotEmpty($notes[0]->created_at);
    }
}

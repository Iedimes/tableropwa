<?php

namespace App\Support;

class Mapper
{
    protected static ?array $center = null;

    protected static array $markers = [];

    protected static array $options = [];

    public static function map(float $latitude, float $longitude, array $options = []): self
    {
        self::$center = ['lat' => $latitude, 'lng' => $longitude];
        self::$markers = [];
        self::$options = $options;

        if (($options['marker'] ?? config('googlmapper.marker', true)) === true) {
            self::$markers[] = [
                'lat' => $latitude,
                'lng' => $longitude,
                'content' => null,
                'title' => '',
            ];
        }

        return new self();
    }

    public static function marker(float $latitude, float $longitude, array $options = []): self
    {
        self::$markers[] = [
            'lat' => $latitude,
            'lng' => $longitude,
            'content' => null,
            'title' => (string) ($options['title'] ?? ''),
        ];

        return new self();
    }

    public static function informationWindow(
        float $latitude,
        float $longitude,
        string $content = '',
        array $options = []
    ): self {
        self::$markers[] = [
            'lat' => $latitude,
            'lng' => $longitude,
            'content' => $content,
            'title' => (string) ($options['markers']['title'] ?? ''),
        ];

        return new self();
    }

    public static function render(?int $item = null): string
    {
        if (! config('googlmapper.enabled', true) || self::$center === null) {
            return '';
        }

        $apiKey = (string) config('googlmapper.key', '');
        $zoom = (int) (self::$options['zoom'] ?? config('googlmapper.zoom', 7));
        $idSuffix = $item ?? 0;
        $mapId = 'map-canvas-' . $idSuffix;
        $centerJson = json_encode(self::$center, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
        $markersJson = json_encode(self::$markers, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
        $keyQuery = $apiKey !== '' ? 'key=' . urlencode($apiKey) . '&' : '';

        return <<<HTML
<div id="{$mapId}" style="width: 100%; height: 100%; margin: 0; padding: 0;"></div>
<script type="text/javascript">
function initGooglMapper_{$idSuffix}() {
    var center = {$centerJson};
    var markers = {$markersJson};
    var map = new google.maps.Map(document.getElementById('{$mapId}'), {
        center: center,
        zoom: {$zoom}
    });
    var activeWindow = null;
    markers.forEach(function (item) {
        var marker = new google.maps.Marker({
            position: { lat: item.lat, lng: item.lng },
            map: map,
            title: item.title || ''
        });
        if (item.content) {
            var infowindow = new google.maps.InfoWindow({ content: item.content });
            marker.addListener('click', function () {
                if (activeWindow) { activeWindow.close(); }
                infowindow.open(map, marker);
                activeWindow = infowindow;
            });
        }
    });
}
</script>
<script async defer src="https://maps.googleapis.com/maps/api/js?{$keyQuery}callback=initGooglMapper_{$idSuffix}"></script>
HTML;
    }
}

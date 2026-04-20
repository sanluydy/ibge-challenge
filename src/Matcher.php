<?php
class Matcher
{
    public function buildIndex($municipios)
    {
        $index = [];

        foreach ($municipios as $m) {
            $key = Normalizer::normalize($m['nome']);
            $index[$key] = $m;
        }

        return $index;
    }

    public function find($input, $index)
    {
        $normalized = Normalizer::normalize($input);

        if (isset($index[$normalized])) {
            return [
                'status' => 'OK',
                'data' => $index[$normalized]
            ];
        }

        $bestScore = 0;
        $best = null;

        foreach ($index as $key => $value) {
            similar_text($normalized, $key, $percent);

            if ($percent > $bestScore) {
                $bestScore = $percent;
                $best = $value;
            }
        }

        if ($bestScore > 80) {
            return [
                'status' => 'OK',
                'data' => $best
            ];
        }

        return ['status' => 'NAO_ENCONTRADO'];
    }
}

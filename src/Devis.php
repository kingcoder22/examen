<?php
namespace Bungalows;
use Bungalows\Base;

class Devis
{
    public function disponibilite($demande): array{
        $refus = [];
        $db = Base::ouvrir();
        $id_bungalow = $demande['id_bungalow'];
        $result = $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll();
        $reservations = $db->query('SELECT r.* FROM reservation r where id_bungalow = ' . $demande['id_bungalow'] . ' ORDER BY r.arrivee, r.id')->fetchAll();
        $fermetures = $db->query('SELECT * FROM fermeture WHERE id_bungalow = ' . $demande['id_bungalow'] . ' ORDER BY id')->fetchAll();
        
        foreach ($reservations as $reservation) {
            $arrivee = $reservation['arrivee'];
            $depart = $reservation['depart'];
            $demande_arrivee = $demande['arrivee'];
            $demande_depart = $demande['depart'];
            if (($demande_arrivee >= $arrivee && $demande_arrivee < $depart) || ($demande_depart > $arrivee && $demande_depart <= $depart)) {
                $refus[] = "Le bungalow est déjà réservé pour cette période.";
                break;
            }
        }
        foreach ($fermetures as $fermeture) {
            $arrivee = $fermeture['debut'];
            $depart = $fermeture['fin'];
            $demande_arrivee = $demande['arrivee'];
            $demande_depart = $demande['depart'];
            if (($demande_arrivee >= $arrivee && $demande_arrivee < $depart) || ($demande_depart > $arrivee && $demande_depart <= $depart)) {
                $refus[] = "Le bungalow est fermé pour cette période.";
                break;
            }
        }
        return $refus;
    }
}
?>

<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class RegionalVisitRequest extends Model {
 protected $guarded = ['id'];
 protected $casts = ['preferred_from'=>'date','preferred_to'=>'date','reviewed_at'=>'datetime'];
 public function marketer() { return $this->belongsTo(Admin::class,'marketer_id'); }
 public function tour() { return $this->belongsTo(RegionalTour::class); }
 public function events() { return $this->hasMany(RegionalVisitRequestEvent::class,'visit_request_id')->orderBy('id'); }
 public const TRANSITIONS = [
  'submitted'=>['under_review','needs_information','approved','declined','cancelled'],
  'under_review'=>['needs_information','approved','declined','cancelled'],
  'needs_information'=>['under_review','approved','declined','cancelled'],
  'approved'=>['scheduled','cancelled'], 'scheduled'=>['completed','cancelled'], 'declined'=>[], 'completed'=>[], 'cancelled'=>[],
 ];
}

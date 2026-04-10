namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassModel extends Model // استخدمت ClassModel لتجنب تعارض الاسم مع PHP
{
    protected $table = 'classes';
    protected $fillable = ['name', 'level'];

    public function students()
    {
        return $this->hasMany(User::class)->where('role', 'student');
    }

    public function absences()
    {
        return $this->hasMany(Absence::class);
    }
}

<?php

namespace CodeKoKura\LaravelOwnable\Tests\Unit;

use CodeKoKura\LaravelOwnable\Tests\TestCase;
use CodeKoKura\LaravelOwnable\Traits\Ownable;
use Illuminate\Database\Eloquent\Model;

class OwnableTraitTest extends TestCase
{
    public function test_is_owner_with_user_id()
    {
        $model = new TestModel(['user_id' => 1]);
        
        $this->assertTrue($model->isOwner(1));
        $this->assertFalse($model->isOwner(2));
    }

    public function test_is_owner_with_user_object()
    {
        $user = (object) ['id' => 1];
        $model = new TestModel(['user_id' => 1]);
        
        $this->assertTrue($model->isOwner($user));
    }

    public function test_multiple_owner_columns()
    {
        $model = new TestModelMultipleOwners(['user_id' => 1, 'manager_id' => 2]);
        
        $this->assertTrue($model->isOwner(1)); // user_id
        $this->assertTrue($model->isOwner(2)); // manager_id
        $this->assertFalse($model->isOwner(3));
    }
}

class TestModel extends Model
{
    use Ownable;
    
    protected $fillable = ['user_id'];
    public $timestamps = false;
}

class TestModelMultipleOwners extends Model
{
    use Ownable;
    
    protected $fillable = ['user_id', 'manager_id'];
    protected $ownableColumns = ['user_id', 'manager_id'];
    public $timestamps = false;
}

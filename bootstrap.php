<?php
// bootstrap.php — ff-franken worker 模式自注册
use function ff\{container, hook};

container('^#hook.[]', ['after']);
hook('after', function(){
    container('#in', null);
    container('#out', null);
});

<?php
namespace app\agent\controller;
use think\Cache;
use think\Db;

class Index extends AgentBase
{
	public function _initialize()
    {
        parent::_initialize();

    }

    /**
     * @author LvGang AA支付 <85·8**8879*06@qq.com>
     * @Note   盘口首页
     * @return \think\response\View
     */
    public function index()
    {
        //p(getVariable('setting'));
        $users = model('Agents')->with('agentsBalance')->where('id', session('agents.id'))->find();
        $noticesMdl = model('SystemsNotices');
        $noticesWhere = ['switch' => 1, 'crowd' => ['in', '2,3'], 'unit_id' => ['in', '-1,'.$users['unit_id']]];
        $notices = $noticesMdl->getList($noticesWhere, 5, [], 'order asc');
        $noticesList = collection($notices['list'])->toArray();
        $bankType = config('dictionary')['bank_type'];
		$view_data = [
            'bankType'      => $bankType,
            'noticesList'   => $notices['list'], // 公告列表（5条）
            'service'       => getVariable('service', $users['unit_id']), // 联系客服
            'isStick'       => cookie('alert') == 1 && !empty($noticesList) && min(array_column($noticesList, 'is_stick')) != 2, //是否弹窗
            'stickId'       => $noticesMdl->where($noticesWhere)->order(['order asc'])->value('id'), // 公告弹窗ID
            'users'         => $users,
            'apiDomain'     => url('gateway/index/unifiedorder') . '?format=json'
		];
		//p($view_data['users']);
        // 销毁第一次登录记录
        cookie('alert', null);

		return view('index', $view_data);
    }

    /**
     * @author LvGang AA支付 <858**887906@qq.com>
     * @Note   商户配置
     * @return \think\response\View
     */
    public function userconfig()
    {

        if (request()->isPost()) {
            $postData = input('post.');

            //验证
            $result = $this->validate($postData, 'UsersValidate.userConfig');
            if(true !== $result){
                // 验证失败 输出错误信息
                return json(['code' => 0, 'msg' => $result]);
            }

            $data = [
                'id' => session('agents.id'),
            ];

            if($postData['passwd']){
                $data['passwd'] = $postData['passwd'];
            }

            return json(model('Agents')->editData($data));
        }

		return view('user/user_config', [
		    'data'  => Db::name('agents')->where('id', session('agents.id'))->find()
        ]);
    }

    /**
     * 关闭谷歌验证（1. 验证密码 2. 修改字段值）
     * @author LvGang 2019/2/13 0013 19:47 AA支付 <858887906@qq.com>
     * @return \think\response\Json
     */
    public function closeGoogle()
    {
        $passwd = input('post.passwd'); // 用户提交的明文密码
        $id = session('agents.id'); // 用户id从session取
        $model = model('Agents');
        $data = $model->where('id', $id)->field('google_token, passwd, passwd_salt')->find();
        // 验证登录密码
        if (!$model->checkPasswd($passwd, $data))
            return json(['code' => 0, 'msg' => '密码错误']);

        if (!$model->where('id', $id)->update(['is_use_google' => 2, 'google_token' => '']))
            return json(['code' => 0, 'msg' => '修改is_use_google失败']);

        return json(['code' => 1, 'msg' => '操作成功']);
    }

    /**
     * 清除缓存
     * @author LvGang 2019/2/16 0016 14:47 AA支付 <858`887906@qq.com>
     * @return \think\response\Json
     */
    public function clearCache()
    {
        $res = deleteFile();
        return json(['code' => (int)$res]);
    }






}

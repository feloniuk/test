<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\DataTables\{
    FaqListDataTable,
    FaqTopicsDataTable,
};

use DB;

use App\Models\{
    Faq,
    FaqTopics,
};

class FaqController extends Controller
{

    public function all(FaqListDataTable $dataTable)
    {
        return $dataTable->render('admin.faq.index');
    }

    public function create(Request $request)
    {
        if(FaqTopics::exists()){

            $topics = FaqTopics::all();

            return view('admin.faq.create', compact('topics'));

        }

        return view('admin.faq.create');
    }

    public function store(Request $request)
    {

        $data = ['status' => 'fail', 'message' => __('Invalid Request')];

        try {
            $faq = new Faq;
            $faq->title = $request->title;
            $faq->description = $request->description;
            $faq->topics_id = $request->topics_id;
            $faq->save();
            $data['status'] = 'success';
            $data['message'] = __('The Faq has been successfully saved.');
        } catch (Exception $e) {
            $data['message'] = $e->getMessage();
        }

        $this->setSessionValue($data);
        return redirect()->route('faq-list');
    }

    public function edit($id)
    {

        $faq = Faq::where('id', $id)->first();

        if(FaqTopics::exists()){

            $topics = FaqTopics::all();

            return view('admin.faq.edit', ['topics' => $topics, 'faq' => $faq]);

        }

        return view('admin.faq.edit', ['faq' => $faq]);

    }

    public function update(Request $request)
    {
        $response = ['status' => 'fail', 'message' => __('Invalid Request')];

        try {

            $id = $request->id;

            Faq::where('id', $id)->update([
                'title' => $request->title,
                'description' => $request->description,
                'topics_id'=> $request->topics_id,

            ]);

            $response['status'] = 'success';
            $response['message'] = __('The Faq has been successfully updated.');
        } catch (Exception $e) {
            $response['message'] = $e->getMessage();
        }

        $this->setSessionValue($response);
        return redirect()->route('faq-list');

    }

    public function delete(Request $request, $id = null)
    {
        $response = ['status' => 'fail', 'message' => __('Invalid Request')];



        if ($request->isMethod('post')) {
            $result = $this->checkExistence($id, 'faq');
            if ($result['status'] === true) {
                Faq::where('id', $id)->delete();
                $response['status'] = 'success';
                $response['message'] = __('The Faq has been successfully deleted.');
            } else {
                $response['message'] = $result['message'];
            }
        }

        $this->setSessionValue($response);
        return redirect()->route('faq-list');

    }

    public function topics_list(FaqTopicsDataTable $dataTable)
    {
        return $dataTable->render('admin.faq.list_topics');
    }

    public function create_topic()
    {
        return view('admin.faq.create_topics');
    }

    public function topics_store(Request $request)
    {
        $data = ['status' => 'fail', 'message' => __('Invalid Request')];

        try {
            $faq = new FaqTopics;
            $faq->title = $request->title;
            $faq->save();
            $data['status'] = 'success';
            $data['message'] = __('The Faq has been successfully saved.');
        } catch (Exception $e) {
            $data['message'] = $e->getMessage();
        }

        $this->setSessionValue($data);
        return redirect()->route('topics_list');
    }

    public function topics_edit($id)
    {
        $faq = FaqTopics::where('id', $id)->first();

        return view('admin.faq.edit_topics', compact('faq'));
    }

    public function topics_update(Request $request)
    {
        $response = ['status' => 'fail', 'message' => __('Invalid Request')];

        try {

            $id = $request->id;

            FaqTopics::where('id', $id)->update([
                'title' => $request->title,
            ]);

            $response['status'] = 'success';
            $response['message'] = __('The Faq has been successfully updated.');
        } catch (Exception $e) {
            $response['message'] = $e->getMessage();
        }

        $this->setSessionValue($response);
        return redirect()->route('topics_list');
    }

    public function topics_delete(Request $request, $id = null)
    {

        $response = ['status' => 'fail', 'message' => __('Invalid Request')];

        if ($request->isMethod('post')) {
            $result = $this->checkExistence($id, 'faq_topics');
            if ($result['status'] === true) {
                FaqTopics::where('id', $id)->delete();
                $response['status'] = 'success';
                $response['message'] = __('The topics has been successfully deleted.');
            } else {
                $response['message'] = $result['message'];
            }
        }

        $this->setSessionValue($response);
        return redirect()->route('topics_list');

    }

}

<style>
    .advanced-search .search-title{
            font-size: 20px;
    line-height: 30px;
    font-weight: 500;
    color: #000;
    margin-bottom: 20px;
    padding-bottom: 9px;
    }
    .advanced-search .search-title:after {
    position: absolute;
    content: '';
    background: #f9f9f9;
    width: 3px;
    height: 2px;
    left: 36px;
    bottom: 0px;
}
.advanced-search .search-title:before {
    position: absolute;
    content: '';
    background: linear-gradient(111.43deg, #29abe2 -1.4%, #00425E 91.89%);
    width: 45px;
    height: 2px;
    left: 0px;
    bottom: 0px;
    -webkit-mask-image: linear-gradient(-75deg, rgba(244,55,55,0.6) 50%, #f43737 50%, rgba(0,0,0,1) 70%);
    -webkit-mask-size: 200%;
    animation: shine 2s infinite;
}
.form-select{

}
</style>

<div class="side-1s dis-n advanced-search">
    <div class="side-boxe bg-clr-fff side-main-bxxx">
        <h5 class="search-title">Search</h5>
        <form action="{{ route('member.listing') }}" method="get" class="default-form"> 
            <div class="row">                                      
                <div class="col-lg-6 col-md-12 col-sm-12 column">
                    <div class="form-group">
                        <label>Age From</label><br>
                        <input type="number" name="age_from" value="" class="form-control">
                    </div>    
                </div>
                 <div class="col-lg-6 col-md-12 col-sm-12 column">
                    <div class="form-group">
                        <label>to</label><br>
                       <input type="number" name="age_to" value="" class="form-control">
                    </div>
                </div>
                 <div class="col-lg-12 col-md-12 col-sm-12 column">
                    <div class="form-group">
                        <label>Member Id</label><br>
                       <input type="text" name="member_code" value="" class="form-control">
                    </div>
                </div>
                 <div class="col-lg-12 col-md-12 col-sm-12 column">
                    <div class="form-group">
                        <label>Maritial Status</label><br>
                        @php $marital_statuses = \App\Models\MaritalStatus::all(); @endphp
                        <select name="marital_status" class="form-control" data-live-search="true">
                            <option value="">Select One</option>
                            @foreach ($marital_statuses as $marital_status)
                                <option value="{{$marital_status->id}}">{{$marital_status->name}}</option>
                            @endforeach          
                        </select>
                        
                    </div>
                </div>
                <div class="col-lg-9">
                     <div class="text-right">
                        <button type="submit" class="btn btn-welcome">Search</button>
                     </div>
                </div>
                <div class="col-lg-10 mt-2">
                     <div class="text-right">
                        <a href="{{ route('member.search') }}" style="text-decoration: underline;color: #164f60;">Go to advanced search</a>
                     </div>
                </div>
            </div>
        </form>
    </div>
</div>
   
   
   
   

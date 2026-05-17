<x-mail::message>
# Leave Request Approved

Hello {{ $leaveRequest->employee->user->name ?? 'Employee' }},

We are pleased to inform you that your leave request has been **approved**.

<x-mail::panel>
**Leave Type:** {{ ucfirst($leaveRequest->type) }}  
**From:** {{ \Carbon\Carbon::parse($leaveRequest->from_date)->format('F j, Y') }}  
**To:** {{ \Carbon\Carbon::parse($leaveRequest->to_date)->format('F j, Y') }}  
**Total Days:** {{ $leaveRequest->total_days }}  
</x-mail::panel>

If you have any questions or need to make adjustments, please contact HR.

<x-mail::button :url="url('/employee/leaves')">
View Leave Requests
</x-mail::button>

Thanks,<br>
HR Department, {{ config('app.name') }}
</x-mail::message>
